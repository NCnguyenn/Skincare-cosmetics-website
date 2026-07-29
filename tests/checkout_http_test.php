<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

final class CheckoutHttpFailure extends RuntimeException {}

function httpTrue(bool $value, string $message): void { if (!$value) throw new CheckoutHttpFailure($message); }
function httpSame(mixed $expected, mixed $actual, string $message): void {
    if ($expected !== $actual) throw new CheckoutHttpFailure($message . ' Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true) . '.');
}
function httpScalar(PDO $db, string $sql, array $parameters = []): mixed {
    $statement = $db->prepare($sql); $statement->execute($parameters); return $statement->fetchColumn();
}
function countUserOrders(PDO $db, int $userId): int { return (int) httpScalar($db, 'SELECT COUNT(*) FROM orders WHERE user_id = ?', [$userId]); }
function httpOrderArtifacts(PDO $db, int $userId, int $productId): array {
    return [
        'orders' => countUserOrders($db, $userId),
        'addresses' => (int) httpScalar($db, 'SELECT COUNT(*) FROM order_shipping_addresses osa JOIN orders o ON o.id=osa.order_id WHERE o.user_id=?', [$userId]),
        'items' => (int) httpScalar($db, 'SELECT COUNT(*) FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE o.user_id=?', [$userId]),
        'payments' => (int) httpScalar($db, 'SELECT COUNT(*) FROM payments p JOIN orders o ON o.id=p.order_id WHERE o.user_id=?', [$userId]),
        'histories' => (int) httpScalar($db, 'SELECT COUNT(*) FROM order_status_histories h JOIN orders o ON o.id=h.order_id WHERE o.user_id=?', [$userId]),
        'movements' => (int) httpScalar($db, 'SELECT COUNT(*) FROM inventory_movements im JOIN order_items oi ON oi.id=im.order_item_id JOIN orders o ON o.id=oi.order_id WHERE o.user_id=?', [$userId]),
        'stock' => (int) httpScalar($db, 'SELECT stock_quantity FROM products WHERE id=?', [$productId]),
    ];
}
function httpPortIsOpen(int $port): bool {
    $socket = @fsockopen('127.0.0.1', $port, $errno, $error, 0.05);
    if ($socket === false) return false; fclose($socket); return true;
}
function httpPollProcess($process, float $seconds): array {
    $deadline = microtime(true) + $seconds;
    do { $status = proc_get_status($process); if (!$status['running']) return $status; usleep(50000); } while (microtime(true) < $deadline);
    return proc_get_status($process);
}
function httpStopServer($process, int $port): ?string {
    @proc_terminate($process); $status = httpPollProcess($process, 5.0);
    if ($status['running']) { @proc_terminate($process, 9); $status = httpPollProcess($process, 2.0); }
    if ($status['running']) return "PHP test server on port {$port} did not stop after bounded termination.";
    proc_close($process);
    return httpPortIsOpen($port) ? "PHP test server port {$port} remained open." : null;
}
function httpRemoveArtifact(string $path): ?string {
    $deadline = microtime(true) + 3.0;
    while (is_file($path) && microtime(true) < $deadline) { @unlink($path); if (is_file($path)) usleep(50000); }
    return is_file($path) ? "Cleanup left test artifact: {$path}" : null;
}
function httpRequest(string $method, string $url, ?string $body, array &$cookies, string $contentType = 'application/x-www-form-urlencoded'): array {
    $headers = "Accept: text/html,application/json\r\n";
    if ($body !== null) $headers .= "Content-Type: {$contentType}\r\nContent-Length: " . strlen($body) . "\r\n";
    if ($cookies !== []) $headers .= 'Cookie: ' . implode('; ', array_map(fn($k, $v) => $k . '=' . $v, array_keys($cookies), $cookies)) . "\r\n";
    $context = stream_context_create(['http' => ['method' => $method, 'header' => $headers, 'content' => $body ?? '', 'ignore_errors' => true, 'follow_location' => 0, 'timeout' => 8]]);
    $responseBody = file_get_contents($url, false, $context); $responseHeaders = $http_response_header ?? [];
    preg_match('/\s(\d{3})\s/', $responseHeaders[0] ?? '', $statusMatch); $location = '';
    foreach ($responseHeaders as $header) {
        if (stripos($header, 'Set-Cookie:') === 0 && preg_match('/^Set-Cookie:\s*([^=;]+)=([^;]*)/i', $header, $cookie)) $cookies[$cookie[1]] = $cookie[2];
        if (stripos($header, 'Location:') === 0) $location = trim(substr($header, 9));
    }
    $text = $responseBody === false ? '' : $responseBody;
    return ['status' => (int) ($statusMatch[1] ?? 0), 'headers' => $responseHeaders, 'location' => $location, 'body' => $text, 'json' => json_decode($text, true)];
}
function httpGet(string $url, array &$cookies): array { return httpRequest('GET', $url, null, $cookies); }
function httpPostForm(string $url, array $form, array &$cookies): array { return httpRequest('POST', $url, http_build_query($form), $cookies); }
function httpPostJson(string $url, string|array $json, array &$cookies): array {
    return httpRequest('POST', $url, is_array($json) ? (string) json_encode($json) : $json, $cookies, 'application/json');
}
function httpHidden(string $html, string $name): string {
    $quoted = preg_quote($name, '/');
    if (!preg_match('/<input[^>]+name=["\']' . $quoted . '["\'][^>]+value=["\']([^"\']*)["\']/i', $html, $match)) throw new CheckoutHttpFailure("Missing hidden input {$name}.");
    return html_entity_decode($match[1], ENT_QUOTES, 'UTF-8');
}
function httpLogin(string $baseUrl, string $email, string $password, array &$cookies): array {
    $page = httpGet($baseUrl . '/login.php', $cookies); httpSame(200, $page['status'], 'Login form must load.');
    return httpPostForm($baseUrl . '/login.php', ['csrf_token' => httpHidden($page['body'], 'csrf_token'), 'email' => $email, 'password' => $password], $cookies);
}
function httpCleanup(PDO $db, array $userIds, ?array $product): void {
    if ($db->inTransaction()) $db->rollBack();
    if ($userIds !== []) {
        $marks = implode(',', array_fill(0, count($userIds), '?'));
        $db->prepare("UPDATE users SET default_address_id = NULL WHERE id IN ({$marks})")->execute($userIds);
        foreach ([
            "DELETE im FROM inventory_movements im JOIN order_items oi ON oi.id=im.order_item_id JOIN orders o ON o.id=oi.order_id WHERE o.user_id IN ({$marks})",
            "DELETE h FROM order_status_histories h JOIN orders o ON o.id=h.order_id WHERE o.user_id IN ({$marks})",
            "DELETE p FROM payments p JOIN orders o ON o.id=p.order_id WHERE o.user_id IN ({$marks})",
            "DELETE oi FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE o.user_id IN ({$marks})",
            "DELETE osa FROM order_shipping_addresses osa JOIN orders o ON o.id=osa.order_id WHERE o.user_id IN ({$marks})",
            "DELETE FROM orders WHERE user_id IN ({$marks})", "DELETE FROM addresses WHERE user_id IN ({$marks})",
            "DELETE FROM password_resets WHERE user_id IN ({$marks})", "DELETE FROM users WHERE id IN ({$marks})",
        ] as $sql) $db->prepare($sql)->execute($userIds);
    }
    if ($product !== null) $db->prepare('UPDATE products SET name=?, price=?, stock_quantity=?, status=?, updated_at=? WHERE id=?')->execute([$product['name'], $product['price'], $product['stock_quantity'], $product['status'], $product['updated_at'], $product['id']]);
}

$root = dirname(__DIR__); $php = 'D:\\laragon\\bin\\php\\php-8.3.30-Win32-vs16-x64\\php.exe';
$artifactPath = $root . DIRECTORY_SEPARATOR . 'sessions' . DIRECTORY_SEPARATOR . 'checkout-http-tests';
$sessionPath = $artifactPath . DIRECTORY_SEPARATOR . 'sessions'; if (!is_dir($sessionPath) && !mkdir($sessionPath, 0777, true) && !is_dir($sessionPath)) throw new CheckoutHttpFailure('Could not create session sandbox.');
$socket = stream_socket_server('tcp://127.0.0.1:0', $errno, $error); if ($socket === false) throw new CheckoutHttpFailure("Could not reserve port: {$error}");
$port = (int) substr(strrchr((string) stream_socket_get_name($socket, false), ':'), 1); fclose($socket);
$baseUrl = "http://127.0.0.1:{$port}"; $log = $artifactPath . DIRECTORY_SEPARATOR . "checkout-http-server-{$port}.log"; $process = null; $db = null;
$userIds = []; $product = null; $sessionBefore = glob($sessionPath . '/sess_*') ?: []; $failure = null; $cleanupFailures = [];

try {
    $db = getDB(); $nonce = bin2hex(random_bytes(8)); $password = 'HttpTestPassword!';
    $product = $db->query("SELECT id, legacy_id, name, price, stock_quantity, status, updated_at FROM products ORDER BY id LIMIT 1")->fetch();
    httpTrue((bool) $product, 'A seeded product is required.'); $product['id'] = (int) $product['id'];
    $db->prepare("UPDATE products SET price='19.99', stock_quantity=20, status='active' WHERE id=?")->execute([$product['id']]);
    $insertUser = $db->prepare("INSERT INTO users(email,password_hash,full_name,phone,date_of_birth,gender,profile_completed,status,terms_accepted_at) VALUES(?,?,?,?,?,?,1,'active',NOW())");
    foreach (['a', 'b', 'inactive'] as $label) { $insertUser->execute(["checkout-http-{$nonce}-{$label}@example.test", password_hash($password, PASSWORD_DEFAULT), "HTTP {$label} User", '0912345678', '1990-01-01', 'other']); $userIds[$label] = (int) $db->lastInsertId(); }
    $db->prepare("UPDATE users SET status='inactive' WHERE id=?")->execute([$userIds['inactive']]);
    $insertAddress = $db->prepare("INSERT INTO addresses(user_id,recipient_name,phone,country_code,province_code,province_name,district_code,district_name,ward_code,ward_name,address_line,postal_code) VALUES(?,?,?,'VN','79','Ho Chi Minh City','760','District 1','26740','Ben Nghe Ward',?,?)");
    $addresses = [];
    foreach ([['a','Primary Recipient','Primary Snapshot Street'],['a','Secondary Recipient','Secondary Snapshot Street'],['b','Other Recipient','Other Snapshot Street']] as [$owner,$recipient,$line]) { $insertAddress->execute([$userIds[$owner],$recipient,'0912345678',$line,'700000']); $addresses[]=(int)$db->lastInsertId(); }
    [$primaryAddress, $secondaryAddress, $userBAddress] = $addresses;
    $db->prepare('UPDATE users SET default_address_id=? WHERE id=?')->execute([$primaryAddress,$userIds['a']]);
    $db->prepare('UPDATE users SET default_address_id=? WHERE id=?')->execute([$userBAddress,$userIds['b']]);

    $descriptors=[0=>['pipe','r'],1=>['file',$log,'a'],2=>['file',$log,'a']];
    $process=proc_open([$php,'-d','session.save_path='.$sessionPath,'-S',"127.0.0.1:{$port}",'-t',$root],$descriptors,$pipes,$root);
    httpTrue(is_resource($process),'Could not start PHP test server.'); fclose($pipes[0]);
    for($attempt=0;$attempt<50 && !httpPortIsOpen($port);$attempt++) usleep(100000);
    httpTrue(httpPortIsOpen($port),'PHP test server did not become ready.');

    $anonymous=[]; httpSame(400,httpPostJson($baseUrl.'/checkout-api.php','{',$anonymous)['status'],'Malformed JSON must return 400.');
    httpSame(403,httpPostJson($baseUrl.'/checkout-api.php',['action'=>'quote'],$anonymous)['status'],'Missing authentication must return 403.');
    $inactiveCookies=[]; $inactiveLogin=httpLogin($baseUrl,"checkout-http-{$nonce}-inactive@example.test",$password,$inactiveCookies);
    httpSame(200,$inactiveLogin['status'],'Inactive user login must be rejected without redirect.');
    $inactiveGuard=httpGet($baseUrl.'/checkout.php',$inactiveCookies);
    httpSame(302,$inactiveGuard['status'],'Rejected inactive login must not establish checkout access.');
    httpTrue(str_starts_with($inactiveGuard['location'],'login.php'),'Rejected inactive login must remain unauthenticated.');

    $cookiesA=[]; $loginA=httpLogin($baseUrl,"checkout-http-{$nonce}-a@example.test",$password,$cookiesA); httpSame(302,$loginA['status'],'Active user must log in.');
    $checkout=httpGet($baseUrl.'/checkout.php',$cookiesA); httpSame(200,$checkout['status'],'Checkout must load after login.');
    $csrf=httpHidden($checkout['body'],'csrf_token'); $token=httpHidden($checkout['body'],'checkout_token');
    httpTrue((bool)preg_match('/name="address_id" value="'.$primaryAddress.'" checked/', $checkout['body']),'Default address must be preselected.');
    httpTrue(str_contains($checkout['body'],'value="'.$secondaryAddress.'"'),'Secondary owned address must be selectable.');
    $legacyId=(string)$product['legacy_id']; $items=[['id'=>$legacyId,'quantity'=>1,'price'=>'0.01']];
    $badCsrf=httpPostJson($baseUrl.'/checkout-api.php',['action'=>'quote','csrf_token'=>'bad','items'=>$items,'shipping_code'=>'standard'],$cookiesA); httpSame(403,$badCsrf['status'],'Bad CSRF must return 403.');
    $quoteResponse=httpPostJson($baseUrl.'/checkout-api.php',['action'=>'quote','csrf_token'=>$csrf,'items'=>$items,'shipping_code'=>'standard'],$cookiesA);
    httpSame(200,$quoteResponse['status'],'Authenticated quote must return 200.');
    $databasePrice=number_format(19.99,2,'.',''); httpSame($databasePrice,$quoteResponse['json']['items'][0]['unit_price'],'HTTP quote must ignore forged price.');

    $placeForm=['action'=>'place_order','csrf_token'=>$csrf,'checkout_token'=>$token,'cart_payload'=>json_encode($items),'shipping_code'=>'standard','promotion_code'=>'','payment_method'=>'cod','address_id'=>$secondaryAddress];
    $badPlaceForm=$placeForm; $badPlaceForm['csrf_token']='bad';
    httpSame(403,httpPostForm($baseUrl.'/checkout.php',$badPlaceForm,$cookiesA)['status'],'Bad form CSRF must return 403.');
    $db->prepare('UPDATE addresses SET deleted_at=NOW() WHERE id=?')->execute([$secondaryAddress]);
    $deleted=httpPostForm($baseUrl.'/checkout.php',$placeForm,$cookiesA); httpSame(422,$deleted['status'],'Deleted address must return 422.'); httpTrue(str_contains($deleted['body'],'alert-danger'),'Deleted address must render an error.');
    $db->prepare('UPDATE addresses SET deleted_at=NULL WHERE id=?')->execute([$secondaryAddress]);
    $stockForm=$placeForm; $stockForm['cart_payload']=json_encode([['id'=>$legacyId,'quantity'=>21]]);
    $beforeArtifacts=httpOrderArtifacts($db,$userIds['a'],$product['id']); $stockFailure=httpPostForm($baseUrl.'/checkout.php',$stockForm,$cookiesA); httpSame(422,$stockFailure['status'],'Insufficient stock must return 422.');
    httpSame($beforeArtifacts,httpOrderArtifacts($db,$userIds['a'],$product['id']),'Insufficient stock must roll back every order artifact and stock change.');

    $placeResponse=httpPostForm($baseUrl.'/checkout.php',$placeForm,$cookiesA); httpSame(302,$placeResponse['status'],'Committed order must redirect.');
    httpTrue(str_starts_with($placeResponse['location'],'order-success.php?order='),'Redirect must target success page.');
    $orderNumber=rawurldecode(substr($placeResponse['location'],strlen('order-success.php?order=')));
    $success=httpGet($baseUrl.'/'.$placeResponse['location'],$cookiesA); httpSame(200,$success['status'],'Owner success page must load.');
    $successHtml=$success['body']; httpTrue(str_contains($successHtml,'LUMENORA_ORDER_PLACED'),'Success page must authorize cart cleanup.');
    $historicalSuccess=httpGet($baseUrl.'/'.$placeResponse['location'],$cookiesA);
    httpTrue(!str_contains($historicalSuccess['body'],'LUMENORA_ORDER_PLACED'),'A historical success-page revisit must not authorize clearing a newly built cart.');
    $countBeforeRetry=countUserOrders($db,$userIds['a']); $retryResponse=httpPostForm($baseUrl.'/checkout.php',$placeForm,$cookiesA);
    httpSame(200,$retryResponse['status'],'Consumed token retry must render a correction instead of redirecting.');
    httpSame($countBeforeRetry,countUserOrders($db,$userIds['a']),'Consumed token cannot create a second order.');
    $freshToken=httpHidden($retryResponse['body'],'checkout_token');
    httpTrue($freshToken !== $placeForm['checkout_token'],'Consumed-token correction must issue a fresh checkout token.');
    $correctedForm=$placeForm; $correctedForm['checkout_token']=$freshToken;
    $correctedResponse=httpPostForm($baseUrl.'/checkout.php',$correctedForm,$cookiesA);
    httpSame(302,$correctedResponse['status'],'Fresh correction token must remain usable for a legitimate order.');
    httpSame($countBeforeRetry+1,countUserOrders($db,$userIds['a']),'Fresh correction token must commit exactly one new order.');
    $profile=httpGet($baseUrl.'/profile.php?tab=orders',$cookiesA); httpSame(200,$profile['status'],'Profile history must load.'); httpTrue(str_contains($profile['body'],$orderNumber),'Profile history must list the order.');
    $placedSnapshot=$db->prepare('SELECT oi.product_name, oi.unit_price FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE o.order_number=?');
    $placedSnapshot->execute([$orderNumber]); $placedSnapshot=$placedSnapshot->fetch();
    httpTrue((bool)$placedSnapshot,'Placed order item snapshot must exist.');
    httpSame((string)$product['name'],(string)$placedSnapshot['product_name'],'Order item must snapshot the canonical product name.');
    httpSame(number_format(19.99,2,'.',''),number_format((float)$placedSnapshot['unit_price'],2,'.',''),'Order item must snapshot the canonical product price.');
    $mutatedName='Mutated Live Product '.$nonce; $mutatedPrice='9876.54';
    $db->prepare('UPDATE products SET name=?, price=? WHERE id=?')->execute([$mutatedName,$mutatedPrice,$product['id']]);
    $detail=httpGet($baseUrl.'/order-detail.php?order='.rawurlencode($orderNumber),$cookiesA); httpSame(200,$detail['status'],'Owner detail must load.');
    httpTrue(str_contains($detail['body'],'Secondary Snapshot Street'),'Detail must show the address snapshot.');
    httpTrue((bool)preg_match('/<h2[^>]*>Items<\/h2>(.*?)<\/section>/s',$detail['body'],$detailItems),'Detail must render an items section.');
    httpTrue(str_contains($detailItems[1],htmlspecialchars((string)$placedSnapshot['product_name'],ENT_QUOTES,'UTF-8')),'Detail items must display the original product-name snapshot.');
    httpTrue(str_contains($detailItems[1],number_format((float)$placedSnapshot['unit_price'],2)),'Detail items must display the original product-price snapshot.');
    httpTrue(!str_contains($detailItems[1],$mutatedName),'Detail items must not display the mutated live product name.');
    httpTrue(!str_contains($detailItems[1],number_format((float)$mutatedPrice,2)),'Detail items must not display the mutated live product price.');
    $db->prepare("UPDATE addresses SET address_line='Mutated Live Address' WHERE id=?")->execute([$secondaryAddress]);
    $detailAfter=httpGet($baseUrl.'/order-detail.php?order='.rawurlencode($orderNumber),$cookiesA);
    httpTrue(str_contains($detailAfter['body'],'Secondary Snapshot Street')&&!str_contains($detailAfter['body'],'Mutated Live Address'),'Order detail must retain immutable address snapshots.');

    $cookiesB=[]; httpSame(302,httpLogin($baseUrl,"checkout-http-{$nonce}-b@example.test",$password,$cookiesB)['status'],'User B must log in.');
    $checkoutB=httpGet($baseUrl.'/checkout.php',$cookiesB); $csrfB=httpHidden($checkoutB['body'],'csrf_token'); $tokenB=httpHidden($checkoutB['body'],'checkout_token');
    $bankForm=['action'=>'place_order','csrf_token'=>$csrfB,'checkout_token'=>$tokenB,'cart_payload'=>json_encode($items),'shipping_code'=>'standard','promotion_code'=>'','payment_method'=>'bank_transfer','address_id'=>$userBAddress];
    $bank=httpPostForm($baseUrl.'/checkout.php',$bankForm,$cookiesB); httpSame(302,$bank['status'],'Bank transfer order must redirect.');
    $bankNumber=rawurldecode(substr($bank['location'],strlen('order-success.php?order=')));
    httpSame('pending',(string)httpScalar($db,'SELECT p.status FROM payments p JOIN orders o ON o.id=p.order_id WHERE o.order_number=? AND p.method=?',[$bankNumber,'bank_transfer']),'Bank transfer payment must remain pending.');
    $crossUserDetailStatus=httpGet($baseUrl.'/order-detail.php?order='.rawurlencode($bankNumber),$cookiesA)['status']; httpSame(404,$crossUserDetailStatus,'Another user order must look missing.');

    $db->prepare("UPDATE users SET status='inactive' WHERE id=?")->execute([$userIds['a']]);
    $inactiveApi=httpPostJson($baseUrl.'/checkout-api.php',['action'=>'quote','csrf_token'=>$csrf,'items'=>$items,'shipping_code'=>'standard'],$cookiesA); httpSame(403,$inactiveApi['status'],'An inactive authenticated session must be rejected.');
    $db->prepare("UPDATE users SET status='active' WHERE id=?")->execute([$userIds['a']]);
} catch(Throwable $error) { $failure=$error; }
finally {
    if(is_resource($process)){ $stop=httpStopServer($process,$port); if($stop!==null)$cleanupFailures[]=$stop; }
    if($db instanceof PDO){ try{ httpCleanup($db,array_values($userIds),$product); if($product!==null){$restored=$db->prepare('SELECT name, price, stock_quantity, status, updated_at FROM products WHERE id=?');$restored->execute([$product['id']]);$restored=$restored->fetch();httpSame((string)$product['name'],(string)$restored['name'],'Cleanup must restore product name.');httpSame(number_format((float)$product['price'],2,'.',''),number_format((float)$restored['price'],2,'.',''),'Cleanup must restore product price.');httpSame((int)$product['stock_quantity'],(int)$restored['stock_quantity'],'Cleanup must restore product stock.');httpSame((string)$product['status'],(string)$restored['status'],'Cleanup must restore product status.');httpSame((string)$product['updated_at'],(string)$restored['updated_at'],'Cleanup must restore product timestamp.');} }catch(Throwable $e){$cleanupFailures[]='Database cleanup failed: '.$e->getMessage();} }
    $sessionAfter=glob($sessionPath.'/sess_*')?:[]; foreach(array_diff($sessionAfter,$sessionBefore) as $file){$remove=httpRemoveArtifact($file);if($remove!==null)$cleanupFailures[]=$remove;}
    $remove=httpRemoveArtifact($log);if($remove!==null)$cleanupFailures[]=$remove;
}
if($failure!==null||$cleanupFailures!==[]){$messages=$cleanupFailures;if($failure!==null)array_unshift($messages,$failure->getMessage());fwrite(STDERR,'FAIL: '.implode("\nFAIL: ",$messages)."\n");exit(1);}
echo "PASS: authenticated checkout HTTP flow and ownership controls\n";
