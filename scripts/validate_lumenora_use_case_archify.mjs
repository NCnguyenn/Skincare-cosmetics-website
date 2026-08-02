import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const docs = path.join(root, 'docs');
const modelPath = path.join(docs, 'lumenora-use-case-overview-archify.json');
const svgPath = path.join(docs, 'lumenora-use-case-overview-archify.svg');
const htmlPath = path.join(docs, 'lumenora-use-case-overview-archify.html');
const reportPath = path.join(docs, 'lumenora-use-case-overview-validation.json');
const modelOnly = process.argv.includes('--model-only');

const expectedActors = ['Visitor / Guest', 'Authenticated Customer', 'Admin', 'SePay'];
const expectedGroups = ['Discovery & Content', 'Shopping & Checkout', 'Customer Account & Orders', 'Admin Catalog', 'Admin Operations', 'Payment Integration'];
const expectedUseCases = [
  'View Home Page', 'Browse Product Catalog', 'Search / Filter / Sort Products', 'View Product Details', 'View Product Recommendations', 'Add Product to Cart', 'Add Product to Wishlist', 'Manage Cart', 'Manage Wishlist', 'Take Skin Quiz', 'Generate Product Recommendations', 'Read Blog & Articles', 'Contact Store', 'Subscribe to Newsletter', 'Register Account', 'Complete Profile', 'Sign In', 'Sign Out',
  'View Cart', 'Add Cart Item', 'Update Cart Quantity', 'Remove Cart Item', 'Apply Promotion Code', 'Request Canonical Cart Quote', 'Checkout', 'Choose Delivery Address', 'Add Delivery Address', 'Select Shipping Method', 'Select Payment Method', 'Place Order', 'Persist Order Snapshot', 'Create Payment Record', 'View Order Confirmation',
  'Manage Personal Information', 'Manage Address Book', 'View Own Order History', 'View Own Order Details', 'View Own Order Status', 'View Own Payment Status',
  'View Admin Dashboard', 'Manage Products', 'Create Product', 'Edit Product', 'Manage Price & Stock', 'Assign Brand, Category, Type & Display Tag', 'Upload Product Images', 'Activate Product', 'Deactivate Product', 'Manage Product Taxonomy', 'Manage Brands', 'Manage Categories', 'Manage Product Types',
  'Manage Orders', 'View Admin Order Details', 'Update Fulfilment Status', 'Manage Customers', 'View Customer Details', 'Suspend Customer', 'Reactivate Customer', 'Manage Content', 'Create / Edit / Publish Blog Posts', 'Review Contact Messages', 'Update Contact Message Status', 'Manage Newsletter Subscriber Status', 'Configure Store Operations', 'Configure Shipping Methods', 'Manage Promotions', 'Configure SePay Settings',
  'Receive Bank Transfer Webhook', 'Authenticate Webhook Token', 'Extract Order Number', 'Match Order & Verify Amount', 'Update Payment Status', 'Update Order Status',
];
const includePairs = [
  ['Take Skin Quiz', 'Generate Product Recommendations'], ['View Product Details', 'View Product Recommendations'], ['Manage Cart', 'Update Cart Quantity'], ['Manage Cart', 'Remove Cart Item'], ['Manage Cart', 'Request Canonical Cart Quote'], ['Register Account', 'Complete Profile'], ['Checkout', 'Choose Delivery Address'], ['Checkout', 'Select Shipping Method'], ['Checkout', 'Select Payment Method'], ['Checkout', 'Request Canonical Cart Quote'], ['Checkout', 'Place Order'], ['Place Order', 'Persist Order Snapshot'], ['Place Order', 'Create Payment Record'], ['Place Order', 'View Order Confirmation'], ['Manage Personal Information', 'Manage Address Book'], ['Manage Products', 'Create Product'], ['Manage Products', 'Edit Product'], ['Manage Products', 'Manage Price & Stock'], ['Manage Products', 'Assign Brand, Category, Type & Display Tag'], ['Manage Products', 'Upload Product Images'], ['Manage Products', 'Activate Product'], ['Manage Products', 'Deactivate Product'], ['Manage Product Taxonomy', 'Manage Brands'], ['Manage Product Taxonomy', 'Manage Categories'], ['Manage Product Taxonomy', 'Manage Product Types'], ['Manage Orders', 'View Admin Order Details'], ['Manage Orders', 'Update Fulfilment Status'], ['Manage Customers', 'View Customer Details'], ['Manage Customers', 'Suspend Customer'], ['Manage Customers', 'Reactivate Customer'], ['Manage Content', 'Create / Edit / Publish Blog Posts'], ['Manage Content', 'Review Contact Messages'], ['Manage Content', 'Update Contact Message Status'], ['Manage Content', 'Manage Newsletter Subscriber Status'], ['Configure Store Operations', 'Configure Shipping Methods'], ['Configure Store Operations', 'Manage Promotions'], ['Configure Store Operations', 'Configure SePay Settings'], ['Receive Bank Transfer Webhook', 'Authenticate Webhook Token'], ['Receive Bank Transfer Webhook', 'Extract Order Number'], ['Receive Bank Transfer Webhook', 'Match Order & Verify Amount'], ['Receive Bank Transfer Webhook', 'Update Payment Status'], ['Receive Bank Transfer Webhook', 'Update Order Status'],
];
const extendPairs = [['Search / Filter / Sort Products', 'Browse Product Catalog'], ['Add Product to Cart', 'View Product Details'], ['Add Product to Wishlist', 'View Product Details'], ['Apply Promotion Code', 'Manage Cart'], ['Apply Promotion Code', 'Checkout'], ['Add Delivery Address', 'Choose Delivery Address'], ['View Own Payment Status', 'View Own Order Details']];

function readJson(file) { return JSON.parse(fs.readFileSync(file, 'utf8')); }
function reportBox(node, padding = 0) { return { x: node.x - node.width / 2 - padding, y: node.y - node.height / 2 - padding, width: node.width + padding * 2, height: node.height + padding * 2 }; }
function overlap(a, b) { return a.x < b.x + b.width && a.x + a.width > b.x && a.y < b.y + b.height && a.y + a.height > b.y; }
function pointInRect(point, rect) { return point.x >= rect.x && point.x <= rect.x + rect.width && point.y >= rect.y && point.y <= rect.y + rect.height; }
function segmentHitsRect(a, b, rect) {
  if (a.x === b.x) return a.x >= rect.x && a.x <= rect.x + rect.width && Math.max(a.y, b.y) >= rect.y && Math.min(a.y, b.y) <= rect.y + rect.height;
  if (a.y === b.y) return a.y >= rect.y && a.y <= rect.y + rect.height && Math.max(a.x, b.x) >= rect.x && Math.min(a.x, b.x) <= rect.x + rect.width;
  return false;
}
function relationKey(relation, byId) { return [byId.get(relation.from)?.label, byId.get(relation.to)?.label]; }

const errors = [];
const warnings = [];
const result = { status: 'fail', modelOnly, errors, warnings, counts: {}, geometry: {} };
try {
  if (!fs.existsSync(modelPath)) throw new Error(`Missing model: ${modelPath}`);
  const model = readJson(modelPath);
  const actors = model.actors ?? [];
  const groups = model.groups ?? [];
  const useCases = model.useCases ?? [];
  const relationships = model.relationships ?? [];
  const byId = new Map([...actors, ...useCases].map(item => [item.id, item]));
  const byLabel = new Map([...actors, ...useCases].map(item => [item.label, item]));
  result.counts = {
    actorCount: actors.length,
    systemBoundaryCount: model.boundary ? 1 : 0,
    groupCount: groups.length,
    useCaseCount: useCases.length,
    associationCount: relationships.filter(r => r.type === 'association').length,
    includeCount: relationships.filter(r => r.type === 'include').length,
    extendCount: relationships.filter(r => r.type === 'extend').length,
    generalizationCount: relationships.filter(r => r.type === 'generalization').length,
  };
  if (actors.length !== 4 || expectedActors.some(label => !byLabel.has(label))) errors.push('Actor contract failed: expected exactly the four required actors.');
  if (groups.length !== 6 || expectedGroups.some(label => !groups.some(group => group.label === label))) errors.push('Group contract failed: expected the six required function groups.');
  if (useCases.length !== 74 || expectedUseCases.length !== 74 || expectedUseCases.some(label => !byLabel.has(label))) errors.push('Use-case contract failed: expected all 74 requested use cases exactly once.');
  if (!model.boundary || model.boundary.title !== 'Lumenora E-commerce System') errors.push('System-boundary title contract failed.');
  const pairMatches = (type, pair) => relationships.some(relation => relation.type === type && relationKey(relation, byId)[0] === pair[0] && relationKey(relation, byId)[1] === pair[1]);
  includePairs.forEach(pair => { if (!pairMatches('include', pair)) errors.push(`Missing include: ${pair[0]} -> ${pair[1]}`); });
  extendPairs.forEach(pair => { if (!pairMatches('extend', pair)) errors.push(`Missing extend: ${pair[0]} -> ${pair[1]}`); });
  if (!relationships.some(r => r.type === 'generalization' && r.from === 'customer' && r.to === 'visitor')) errors.push('Missing Authenticated Customer -> Visitor / Guest generalization.');
  if (relationships.filter(r => r.type === 'association' && r.from === 'sepay').length !== 1 || !relationships.some(r => r.type === 'association' && r.from === 'sepay' && r.to === byLabel.get('Receive Bank Transfer Webhook')?.id)) errors.push('SePay must have exactly one association to Receive Bank Transfer Webhook.');
  if (JSON.stringify(model).toLowerCase().includes('delete product')) errors.push('Forbidden Delete Product content found.');
  const b = model.boundary;
  const boundaryRect = { x: b.x, y: b.y, width: b.width, height: b.height };
  const insideBoundary = rect => rect.x >= b.x && rect.y >= b.y && rect.x + rect.width <= b.x + b.width && rect.y + rect.height <= b.y + b.height;
  const actorOutside = actor => !overlap({ x: actor.x - 110, y: actor.y - 35, width: 220, height: 260 }, boundaryRect);
  actors.forEach(actor => { if (!actorOutside(actor)) errors.push(`Actor is inside boundary: ${actor.label}`); });
  groups.forEach(group => { if (!insideBoundary(group)) errors.push(`Group is outside boundary: ${group.label}`); });
  useCases.forEach(node => {
    const rect = reportBox(node);
    if (!insideBoundary(rect)) errors.push(`Use case is outside boundary: ${node.label}`);
    const group = groups.find(item => item.id === node.group);
    if (!group || !insideBoundary(rect) || !insideBoundary({ x: Math.max(rect.x, group.x), y: Math.max(rect.y, group.y), width: Math.min(rect.x + rect.width, group.x + group.width) - Math.max(rect.x, group.x), height: Math.min(rect.y + rect.height, group.y + group.height) - Math.max(rect.y, group.y) })) errors.push(`Use case is not contained by its group: ${node.label}`);
  });
  const ellipseObstacles = useCases.map(node => ({ node, rect: reportBox(node, 8) }));
  let edgeCrossings = 0;
  let endpointErrors = 0;
  let outOfViewRoutes = 0;
  relationships.forEach(relation => {
    const route = relation.route ?? [];
    if (route.length < 2) errors.push(`Relationship has no usable route: ${relation.id}`);
    route.forEach(point => { if (point.x < 0 || point.y < 0 || point.x > model.canvas.width || point.y > model.canvas.height) outOfViewRoutes++; });
    const source = byId.get(relation.from);
    const target = byId.get(relation.to);
    for (let i = 1; i < route.length; i++) {
      for (const obstacle of ellipseObstacles) {
        if (obstacle.node.id === relation.from || obstacle.node.id === relation.to) continue;
        if (segmentHitsRect(route[i - 1], route[i], obstacle.rect)) edgeCrossings++;
      }
    }
    if (relation.type !== 'generalization') {
      const first = route[0];
      const last = route.at(-1);
      const endpointOnSource = source?.id.startsWith('uc_') ? Math.abs(((first.x - source.x) ** 2) / ((source.width / 2) ** 2) + ((first.y - source.y) ** 2) / ((source.height / 2) ** 2) - 1) < 0.08 : true;
      const endpointOnTarget = target?.id.startsWith('uc_') ? Math.abs(((last.x - target.x) ** 2) / ((target.width / 2) ** 2) + ((last.y - target.y) ** 2) / ((target.height / 2) ** 2) - 1) < 0.08 : true;
      if (!endpointOnSource || !endpointOnTarget) endpointErrors++;
    }
  });
  if (edgeCrossings) errors.push(`Relationship route crosses ${edgeCrossings} unrelated ellipse segment(s).`);
  if (outOfViewRoutes) errors.push(`Relationship route has ${outOfViewRoutes} point(s) outside viewBox.`);
  if (endpointErrors) errors.push(`Relationship endpoint contract failed for ${endpointErrors} endpoint(s).`);
  const labels = relationships.filter(r => r.labelBox).map(r => ({ ...r.labelBox, id: r.id, relation: r }));
  let labelCollisions = 0;
  labels.forEach(label => {
    if (label.x < b.x || label.y < b.y || label.x + label.width > b.x + b.width || label.y + label.height > b.y + b.height) labelCollisions++;
    ellipseObstacles.forEach(obstacle => { if (obstacle.node.id !== label.relation.from && obstacle.node.id !== label.relation.to && overlap(label, obstacle.rect)) labelCollisions++; });
  });
  for (let i = 0; i < labels.length; i++) for (let j = i + 1; j < labels.length; j++) if (overlap(labels[i], labels[j])) labelCollisions++;
  if (labelCollisions) errors.push(`Relationship-label collision/clipping count: ${labelCollisions}.`);
  result.geometry = { actorOutsideBoundary: actors.every(actorOutside), edgeCrossings, endpointErrors, outOfViewRoutes, labelCollisions };

  if (!modelOnly) {
    if (!fs.existsSync(svgPath) || !fs.existsSync(htmlPath)) errors.push('Rendered SVG/HTML artifacts are missing.');
    else {
      const svg = fs.readFileSync(svgPath, 'utf8');
      const html = fs.readFileSync(htmlPath, 'utf8');
      const svgCounts = {
        actorCount: (svg.match(/data-actor-id=/g) ?? []).length,
        useCaseCount: (svg.match(/data-use-case-id=/g) ?? []).length,
        relationCount: (svg.match(/data-relationship-id=/g) ?? []).length,
        boundaryCount: (svg.match(/data-system-boundary=/g) ?? []).length,
      };
      result.svgCounts = svgCounts;
      if (svgCounts.actorCount !== 4 || svgCounts.useCaseCount !== 74 || svgCounts.relationCount !== relationships.length || svgCounts.boundaryCount !== 1) errors.push('SVG semantic element counts do not match the model.');
      if (!html.includes('<svg') || !html.includes('id="focusSearch"') || !html.includes('id="themeToggle"')) errors.push('Standalone HTML controls or inline SVG are missing.');
    }
    if (fs.existsSync(reportPath)) {
      try { result.runtime = readJson(reportPath).runtime ?? null; } catch { warnings.push('Runtime receipt could not be read.'); }
    }
    if (result.runtime && result.runtime.visualReview !== 'pass') {
      errors.push('Visual-review contract failed: inspect the PNG and rerun the renderer with LUMENORA_VISUAL_REVIEW=pass.');
    }
  }
  result.status = errors.length === 0 ? 'pass' : 'fail';
} catch (error) {
  errors.push(error instanceof Error ? error.message : String(error));
}
fs.writeFileSync(reportPath, `${JSON.stringify(result, null, 2)}\n`, 'utf8');
console.log(JSON.stringify(result, null, 2));
process.exitCode = errors.length === 0 ? 0 : 1;
