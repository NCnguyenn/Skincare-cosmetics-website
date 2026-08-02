import fs from 'node:fs';

export const canvas = { width: 7200, height: 4800 };

export const palette = {
  canvas: '#F7F5F0',
  boundary: '#15253F',
  ink: '#15253F',
  muted: '#607086',
  publicFill: '#E7F5F2',
  publicStroke: '#147D73',
  customerFill: '#EAF1FB',
  customerStroke: '#356CB5',
  adminFill: '#FFF1DA',
  adminStroke: '#B56C13',
  sepayFill: '#F1EAFE',
  sepayStroke: '#7653B6',
  white: '#FFFFFF',
};

const boundary = {
  id: 'systemBoundary',
  title: 'Lumenora E-commerce System',
  x: 700,
  y: 150,
  width: 5800,
  height: 4500,
};

const groupSpecs = [
  { id: 'discovery', label: 'Discovery & Content', x: 850, y: 420, width: 2750, height: 1250, fill: palette.publicFill, stroke: palette.publicStroke, columns: 4 },
  { id: 'shopping', label: 'Shopping & Checkout', x: 3750, y: 420, width: 2550, height: 1550, fill: palette.customerFill, stroke: palette.customerStroke, columns: 4 },
  { id: 'customer', label: 'Customer Account & Orders', x: 850, y: 1880, width: 2750, height: 900, fill: palette.customerFill, stroke: palette.customerStroke, columns: 3 },
  { id: 'adminCatalog', label: 'Admin Catalog', x: 3750, y: 2170, width: 2550, height: 1150, fill: palette.adminFill, stroke: palette.adminStroke, columns: 4 },
  { id: 'adminOps', label: 'Admin Operations', x: 850, y: 2960, width: 2750, height: 1300, fill: palette.adminFill, stroke: palette.adminStroke, columns: 4 },
  { id: 'payment', label: 'Payment Integration', x: 3750, y: 3450, width: 2550, height: 900, fill: palette.sepayFill, stroke: palette.sepayStroke, columns: 3 },
];

const actorSpecs = [
  { id: 'visitor', label: 'Visitor / Guest', x: 300, y: 720, side: 'left', role: 'public' },
  { id: 'customer', label: 'Authenticated Customer', x: 300, y: 3000, side: 'left', role: 'customer' },
  { id: 'admin', label: 'Admin', x: 6900, y: 720, side: 'right', role: 'admin' },
  { id: 'sepay', label: 'SePay', x: 6900, y: 3000, side: 'right', role: 'sepay' },
];

const useCaseSpecs = {
  discovery: [
    ['View Home Page', 'primary'], ['Browse Product Catalog', 'primary'], ['View Product Details', 'primary'], ['Take Skin Quiz', 'primary'],
    ['Add Product to Cart', 'secondary'], ['Search / Filter / Sort Products', 'secondary'], ['Add Product to Wishlist', 'secondary'], ['Generate Product Recommendations', 'secondary'],
    ['View Product Recommendations', 'secondary'], ['Manage Cart', 'primary'], ['Manage Wishlist', 'primary'], ['Read Blog & Articles', 'primary'],
    ['Contact Store', 'primary'], ['Subscribe to Newsletter', 'primary'], ['Register Account', 'primary'], ['Complete Profile', 'secondary'],
    ['Sign In', 'primary'], ['Sign Out', 'primary'],
  ],
  shopping: [
    ['Checkout', 'primary'], ['View Cart', 'primary'], ['Add Cart Item', 'secondary'], ['Update Cart Quantity', 'secondary'],
    ['Remove Cart Item', 'secondary'], ['Apply Promotion Code', 'secondary'], ['Request Canonical Cart Quote', 'secondary'], ['Choose Delivery Address', 'secondary'],
    ['Add Delivery Address', 'secondary'], ['Select Shipping Method', 'secondary'], ['Select Payment Method', 'secondary'], ['Place Order', 'primary'],
    ['Persist Order Snapshot', 'secondary'], ['Create Payment Record', 'secondary'], ['View Order Confirmation', 'secondary'],
  ],
  customer: [
    ['Manage Personal Information', 'primary'], ['Manage Address Book', 'secondary'], ['View Own Order History', 'primary'],
    ['View Own Order Details', 'primary'], ['View Own Order Status', 'secondary'], ['View Own Payment Status', 'secondary'],
  ],
  adminCatalog: [
    ['View Admin Dashboard', 'primary'], ['Manage Products', 'primary'], ['Create Product', 'secondary'], ['Edit Product', 'secondary'],
    ['Manage Price & Stock', 'secondary'], ['Assign Brand, Category, Type & Display Tag', 'secondary'], ['Upload Product Images', 'secondary'], ['Activate Product', 'secondary'],
    ['Deactivate Product', 'secondary'], ['Manage Product Taxonomy', 'primary'], ['Manage Brands', 'secondary'], ['Manage Categories', 'secondary'], ['Manage Product Types', 'secondary'],
  ],
  adminOps: [
    ['Manage Orders', 'primary'], ['View Admin Order Details', 'secondary'], ['Update Fulfilment Status', 'secondary'], ['Manage Customers', 'primary'],
    ['View Customer Details', 'secondary'], ['Suspend Customer', 'secondary'], ['Reactivate Customer', 'secondary'], ['Manage Content', 'primary'],
    ['Create / Edit / Publish Blog Posts', 'secondary'], ['Review Contact Messages', 'secondary'], ['Update Contact Message Status', 'secondary'], ['Manage Newsletter Subscriber Status', 'secondary'],
    ['Configure Store Operations', 'primary'], ['Configure Shipping Methods', 'secondary'], ['Manage Promotions', 'secondary'], ['Configure SePay Settings', 'secondary'],
  ],
  payment: [
    ['Receive Bank Transfer Webhook', 'primary'], ['Authenticate Webhook Token', 'secondary'], ['Extract Order Number', 'secondary'],
    ['Match Order & Verify Amount', 'secondary'], ['Update Payment Status', 'secondary'], ['Update Order Status', 'secondary'],
  ],
};

const key = (label) => {
  const words = label.replace(/&/g, ' and ').replace(/[^A-Za-z0-9]+/g, ' ').trim().split(/\s+/).filter(Boolean);
  return words.map((word, index) => index === 0 ? word.toLowerCase() : word[0].toUpperCase() + word.slice(1).toLowerCase()).join('');
};

const useCaseIdByLabel = new Map();
const useCaseId = (label) => {
  if (!useCaseIdByLabel.has(label)) useCaseIdByLabel.set(label, `uc_${key(label)}`);
  return useCaseIdByLabel.get(label);
};

function gridNodes(group) {
  const specs = useCaseSpecs[group.id];
  const columns = group.columns;
  const rows = Math.ceil(specs.length / columns);
  const gapX = columns === 3 ? 80 : 60;
  const nodeWidth = Math.min(600, Math.floor((group.width - 140 - ((columns - 1) * gapX)) / columns));
  const totalWidth = (nodeWidth * columns) + ((columns - 1) * gapX);
  const startX = group.x + Math.floor((group.width - totalWidth) / 2) + (nodeWidth / 2);
  const rowStep = rows <= 2 ? 220 : 210;
  const startY = group.y + 150;
  return specs.map(([label, kind], index) => {
    const row = Math.floor(index / columns);
    const column = index % columns;
    return {
      id: useCaseId(label),
      label,
      group: group.id,
      x: Math.round(startX + column * (nodeWidth + gapX)),
      y: Math.round(startY + row * rowStep),
      width: nodeWidth,
      height: kind === 'primary' ? 104 : 84,
      kind,
      row,
      column,
    };
  });
}

function rectForNode(node, padding = 0) {
  return {
    x: node.x - node.width / 2 - padding,
    y: node.y - node.height / 2 - padding,
    width: node.width + padding * 2,
    height: node.height + padding * 2,
  };
}

function intersectsRect(a, b) {
  return a.x < b.x + b.width && a.x + a.width > b.x && a.y < b.y + b.height && a.y + a.height > b.y;
}

function ellipseAnchor(node, toward) {
  const dx = toward.x - node.x;
  const dy = toward.y - node.y;
  const a = node.width / 2;
  const b = node.height / 2;
  const length = Math.sqrt(((dx * dx) / (a * a)) + ((dy * dy) / (b * b))) || 1;
  return { x: node.x + dx / length, y: node.y + dy / length };
}

function actorBounds(actor) {
  return { x: actor.x - 110, y: actor.y - 35, width: 220, height: 260 };
}

function actorAnchor(actor, toward) {
  const direction = toward.x >= actor.x ? 1 : -1;
  return { x: actor.x + direction * 105, y: actor.y + 85 };
}

class MinHeap {
  constructor() { this.items = []; }
  push(item) {
    this.items.push(item);
    let i = this.items.length - 1;
    while (i > 0) {
      const parent = Math.floor((i - 1) / 2);
      if (this.items[parent].score <= this.items[i].score) break;
      [this.items[parent], this.items[i]] = [this.items[i], this.items[parent]];
      i = parent;
    }
  }
  pop() {
    if (this.items.length === 0) return null;
    const first = this.items[0];
    const last = this.items.pop();
    if (this.items.length > 0) {
      this.items[0] = last;
      let i = 0;
      while (true) {
        const left = (i * 2) + 1;
        const right = left + 1;
        let smallest = i;
        if (left < this.items.length && this.items[left].score < this.items[smallest].score) smallest = left;
        if (right < this.items.length && this.items[right].score < this.items[smallest].score) smallest = right;
        if (smallest === i) break;
        [this.items[i], this.items[smallest]] = [this.items[smallest], this.items[i]];
        i = smallest;
      }
    }
    return first;
  }
}

function gridKey(x, y) { return `${x},${y}`; }

function routeWithAStar(start, end, obstacles, reserved) {
  const step = 30;
  const toGrid = (point) => ({ x: Math.max(1, Math.min(Math.floor(canvas.width / step) - 1, Math.round(point.x / step))), y: Math.max(1, Math.min(Math.floor(canvas.height / step) - 1, Math.round(point.y / step))) });
  const blocked = (x, y) => {
    if (x < 1 || y < 1 || x >= Math.floor(canvas.width / step) || y >= Math.floor(canvas.height / step)) return true;
    const point = { x: x * step, y: y * step };
    return obstacles.some(rect => point.x >= rect.x && point.x <= rect.x + rect.width && point.y >= rect.y && point.y <= rect.y + rect.height);
  };
  const nearestFree = point => {
    const origin = toGrid(point);
    if (!blocked(origin.x, origin.y)) return origin;
    for (let radius = 1; radius <= 12; radius++) {
      for (let dx = -radius; dx <= radius; dx++) {
        for (let dy = -radius; dy <= radius; dy++) {
          if (Math.abs(dx) !== radius && Math.abs(dy) !== radius) continue;
          const candidate = { x: origin.x + dx, y: origin.y + dy };
          if (!blocked(candidate.x, candidate.y)) return candidate;
        }
      }
    }
    return origin;
  };
  const startGrid = nearestFree(start);
  const endGrid = nearestFree(end);
  const startKey = gridKey(startGrid.x, startGrid.y);
  const endKey = gridKey(endGrid.x, endGrid.y);
  const open = new MinHeap();
  const scores = new Map([[startKey, 0]]);
  const parents = new Map();
  open.push({ x: startGrid.x, y: startGrid.y, score: 0 });
  const directions = [[1, 0], [-1, 0], [0, 1], [0, -1]];
  let guard = 0;
  while (open.items.length > 0 && guard++ < 250000) {
    const current = open.pop();
    const currentKey = gridKey(current.x, current.y);
    if (currentKey === endKey) {
      const path = [];
      let cursor = currentKey;
      while (cursor) {
        const [x, y] = cursor.split(',').map(Number);
        path.push({ x: x * step, y: y * step });
        cursor = parents.get(cursor);
      }
      return path.reverse();
    }
    const currentScore = scores.get(currentKey) ?? Number.POSITIVE_INFINITY;
    for (const [dx, dy] of directions) {
      const nx = current.x + dx;
      const ny = current.y + dy;
      const nextKey = gridKey(nx, ny);
      if (blocked(nx, ny) && nextKey !== endKey && nextKey !== startKey) continue;
      const penalty = reserved.has(nextKey) ? 7 : 0;
      const nextScore = currentScore + 1 + penalty;
      if (nextScore >= (scores.get(nextKey) ?? Number.POSITIVE_INFINITY)) continue;
      scores.set(nextKey, nextScore);
      parents.set(nextKey, currentKey);
      const heuristic = Math.abs(endGrid.x - nx) + Math.abs(endGrid.y - ny);
      open.push({ x: nx, y: ny, score: nextScore + heuristic });
    }
  }
  return [start, end];
}

function simplifyPath(points) {
  const result = [];
  for (const point of points) {
    const previous = result.at(-1);
    if (previous && Math.abs(previous.x - point.x) < 1 && Math.abs(previous.y - point.y) < 1) continue;
    result.push({ x: Math.round(point.x), y: Math.round(point.y) });
    while (result.length >= 3) {
      const a = result.at(-3);
      const b = result.at(-2);
      const c = result.at(-1);
      if ((a.x === b.x && b.x === c.x) || (a.y === b.y && b.y === c.y)) result.splice(result.length - 2, 1);
      else break;
    }
  }
  return result;
}

function pathLength(route) {
  let length = 0;
  for (let i = 1; i < route.length; i++) length += Math.abs(route[i].x - route[i - 1].x) + Math.abs(route[i].y - route[i - 1].y);
  return length;
}

function labelBoxForRoute(route, label, occupied, obstacles) {
  const width = label === '<<include>>' ? 174 : 164;
  const height = 34;
  const candidates = [];
  const offsets = [10, 44, 78, 112, 146, 180, -10, -44, -78, -112, -146, -180];
  for (let i = 1; i < route.length; i++) {
    const a = route[i - 1];
    const b = route[i];
    const length = Math.abs(b.x - a.x) + Math.abs(b.y - a.y);
    if (length < 90) continue;
    const mid = { x: (a.x + b.x) / 2, y: (a.y + b.y) / 2 };
    if (a.y === b.y) {
      offsets.forEach(offset => candidates.push({ x: mid.x - width / 2, y: mid.y + (offset >= 0 ? offset : offset - height), width, height }));
    } else {
      offsets.forEach(offset => candidates.push({ x: mid.x + (offset >= 0 ? offset : offset - width), y: mid.y - height / 2, width, height }));
    }
  }
  const score = candidate => {
    const outside = candidate.x < boundary.x + 12 || candidate.y < boundary.y + 90
      || candidate.x + candidate.width > boundary.x + boundary.width - 12
      || candidate.y + candidate.height > boundary.y + boundary.height - 20;
    const labelHits = occupied.filter(box => intersectsRect(candidate, box)).length;
    const obstacleHits = obstacles.filter(rect => intersectsRect(candidate, rect)).length;
    const distance = Math.abs(candidate.x - route[0].x) + Math.abs(candidate.y - route[0].y);
    return (outside ? 100000 : 0) + (obstacleHits * 10000) + (labelHits * 5000) + distance / 10000;
  };
  candidates.sort((a, b) => score(a) - score(b));
  return candidates[0] || { x: route[0].x, y: route[0].y, width, height };
}

function buildRelations(useCases, actors) {
  const byLabel = new Map(useCases.map(node => [node.label, node]));
  const actorByLabel = new Map(actors.map(actor => [actor.label, actor]));
  const relations = [];
  let index = 1;
  const add = (type, from, to, label = null) => relations.push({ id: `rel_${String(index++).padStart(3, '0')}`, type, from, to, label });
  const association = (actorLabel, labels) => labels.forEach(label => add('association', actorByLabel.get(actorLabel).id, byLabel.get(label).id));

  add('generalization', 'customer', 'visitor', null);
  association('Visitor / Guest', ['View Home Page', 'Browse Product Catalog', 'View Product Details', 'Take Skin Quiz', 'Read Blog & Articles', 'Contact Store', 'Subscribe to Newsletter', 'Register Account', 'Sign In', 'View Cart', 'Manage Cart', 'Manage Wishlist']);
  association('Authenticated Customer', ['Checkout', 'Manage Personal Information', 'Manage Address Book', 'View Own Order History', 'View Own Order Details', 'View Own Order Status', 'View Own Payment Status', 'Sign Out']);
  association('Admin', ['Sign In', 'Sign Out', 'View Admin Dashboard', 'Manage Products', 'Manage Product Taxonomy', 'Manage Orders', 'Manage Customers', 'Manage Content', 'Configure Store Operations']);
  association('SePay', ['Receive Bank Transfer Webhook']);

  const include = (from, to) => add('include', byLabel.get(from).id, byLabel.get(to).id, '<<include>>');
  const extend = (from, to) => add('extend', byLabel.get(from).id, byLabel.get(to).id, '<<extend>>');
  [
    ['Take Skin Quiz', 'Generate Product Recommendations'], ['View Product Details', 'View Product Recommendations'],
    ['Manage Cart', 'Update Cart Quantity'], ['Manage Cart', 'Remove Cart Item'], ['Manage Cart', 'Request Canonical Cart Quote'],
    ['Register Account', 'Complete Profile'], ['Checkout', 'Choose Delivery Address'], ['Checkout', 'Select Shipping Method'],
    ['Checkout', 'Select Payment Method'], ['Checkout', 'Request Canonical Cart Quote'], ['Checkout', 'Place Order'],
    ['Place Order', 'Persist Order Snapshot'], ['Place Order', 'Create Payment Record'], ['Place Order', 'View Order Confirmation'],
    ['Manage Personal Information', 'Manage Address Book'], ['Manage Products', 'Create Product'], ['Manage Products', 'Edit Product'],
    ['Manage Products', 'Manage Price & Stock'], ['Manage Products', 'Assign Brand, Category, Type & Display Tag'], ['Manage Products', 'Upload Product Images'],
    ['Manage Products', 'Activate Product'], ['Manage Products', 'Deactivate Product'], ['Manage Product Taxonomy', 'Manage Brands'],
    ['Manage Product Taxonomy', 'Manage Categories'], ['Manage Product Taxonomy', 'Manage Product Types'], ['Manage Orders', 'View Admin Order Details'],
    ['Manage Orders', 'Update Fulfilment Status'], ['Manage Customers', 'View Customer Details'], ['Manage Customers', 'Suspend Customer'],
    ['Manage Customers', 'Reactivate Customer'], ['Manage Content', 'Create / Edit / Publish Blog Posts'], ['Manage Content', 'Review Contact Messages'],
    ['Manage Content', 'Update Contact Message Status'], ['Manage Content', 'Manage Newsletter Subscriber Status'], ['Configure Store Operations', 'Configure Shipping Methods'],
    ['Configure Store Operations', 'Manage Promotions'], ['Configure Store Operations', 'Configure SePay Settings'], ['Receive Bank Transfer Webhook', 'Authenticate Webhook Token'],
    ['Receive Bank Transfer Webhook', 'Extract Order Number'], ['Receive Bank Transfer Webhook', 'Match Order & Verify Amount'],
    ['Receive Bank Transfer Webhook', 'Update Payment Status'], ['Receive Bank Transfer Webhook', 'Update Order Status'],
  ].forEach(([from, to]) => include(from, to));
  [
    ['Search / Filter / Sort Products', 'Browse Product Catalog'], ['Add Product to Cart', 'View Product Details'],
    ['Add Product to Wishlist', 'View Product Details'], ['Apply Promotion Code', 'Manage Cart'], ['Apply Promotion Code', 'Checkout'],
    ['Add Delivery Address', 'Choose Delivery Address'], ['View Own Payment Status', 'View Own Order Details'],
  ].forEach(([from, to]) => extend(from, to));

  const byId = new Map([...useCases, ...actors].map(item => [item.id, item]));
  const obstacleRects = useCases.map(node => rectForNode(node, 24));
  const actorRects = actors.map(actorBounds);
  const occupiedLabels = [];
  const reserved = new Set();
  for (const relation of relations) {
    const source = byId.get(relation.from);
    const target = byId.get(relation.to);
    const sourcePoint = source.id.startsWith('uc_') ? ellipseAnchor(source, target) : actorAnchor(source, target);
    const targetPoint = target.id.startsWith('uc_') ? ellipseAnchor(target, source) : actorAnchor(target, source);
    const stubDirection = (point, center) => {
      const dx = point.x - center.x;
      const dy = point.y - center.y;
      const length = Math.sqrt(dx * dx + dy * dy) || 1;
      return { x: point.x + (dx / length) * 45, y: point.y + (dy / length) * 45 };
    };
    const startStub = source.id.startsWith('uc_') ? stubDirection(sourcePoint, source) : sourcePoint;
    const endStub = target.id.startsWith('uc_') ? stubDirection(targetPoint, target) : targetPoint;
    const ignored = new Set([source.id, target.id]);
    const obstacles = obstacleRects.filter((_, i) => !ignored.has(useCases[i].id)).concat(actorRects.filter((_, i) => !ignored.has(actors[i].id)));
    const labelObstacles = obstacleRects.concat(actorRects);
    const raw = relation.type === 'generalization' ? [sourcePoint, targetPoint] : routeWithAStar(startStub, endStub, obstacles, reserved);
    relation.route = simplifyPath([sourcePoint, ...raw, targetPoint]);
    if (relation.type === 'include' || relation.type === 'extend') {
      relation.labelBox = labelBoxForRoute(relation.route, relation.label, occupiedLabels, labelObstacles);
      if (relation.id === 'rel_064') relation.labelBox.x = 2980;
      occupiedLabels.push(relation.labelBox);
    }
    for (const point of relation.route) reserved.add(gridKey(Math.round(point.x / 30), Math.round(point.y / 30)));
  }
  return relations;
}

export function makeModel() {
  const groups = groupSpecs.map(({ columns, ...group }) => group);
  const useCases = groupSpecs.flatMap(gridNodes);
  const actors = actorSpecs.map(actor => ({ ...actor }));
  const relationships = buildRelations(useCases, actors);
  return {
    meta: {
      title: 'Lumenora E-commerce System — UML Use Case Overview',
      description: 'Repository-grounded UML Use Case diagram for Lumenora.',
      quality_profile: 'showcase',
      diagram_type: 'uml-use-case',
      generated_at: new Date().toISOString(),
    },
    canvas,
    boundary,
    groups,
    actors,
    useCases,
    notes: [
      { id: 'noteCheckout', target: useCaseId('Checkout'), x: 3710, y: 1850, width: 500, height: 92, text: '{authenticated customer}\n{profile completed}\n{cart not empty}' },
      { id: 'noteLocalStorage', target: useCaseId('Manage Cart'), x: 1430, y: 1695, width: 570, height: 48, text: 'Browser-local storage only' },
      { id: 'noteImage', target: useCaseId('Activate Product'), x: 4930, y: 3300, width: 480, height: 48, text: 'Requires valid primary image' },
      { id: 'noteRetention', target: useCaseId('Deactivate Product'), x: 710, y: 4305, width: 1100, height: 60, text: 'Historical products and orders are retained; product removal is represented by Deactivate Product.' },
    ],
    relationships,
    palette,
    legend: { x: 3650, y: 4380, width: 2700, height: 150 },
  };
}

export function writeModelJson(path) {
  const model = makeModel();
  fs.writeFileSync(path, `${JSON.stringify(model, null, 2)}\n`, 'utf8');
  return model;
}
