(function (root, factory) {
    const api = factory();
    if (typeof module !== 'undefined' && module.exports) {
        module.exports = api;
    }
    if (root) {
        root.LumenoraStorage = api;
    }
})(typeof window !== 'undefined' ? window : globalThis, function () {
    function productMapHas(productMap, id) {
        return Boolean(productMap && Object.prototype.hasOwnProperty.call(productMap, id));
    }

    function normalizeCartItems(rawItems, productMap) {
        if (!Array.isArray(rawItems)) return [];
        const quantities = {};
        rawItems.forEach((item) => {
            const id = typeof item === 'string' ? item.trim() : String(item?.id || '').trim();
            const rawQuantity = typeof item === 'object' && item !== null ? item.quantity : 1;
            const quantity = Number.parseInt(rawQuantity, 10);
            if (!productMapHas(productMap, id) || !Number.isInteger(quantity) || quantity < 1) return;
            quantities[id] = Math.min(99, (quantities[id] || 0) + quantity);
        });
        return Object.keys(quantities).sort().map((id) => ({ id, quantity: quantities[id] }));
    }

    function normalizeWishlistItems(rawItems, productMap) {
        if (!Array.isArray(rawItems)) return [];
        const ids = new Set();
        rawItems.forEach((item) => {
            const id = typeof item === 'string' ? item.trim() : String(item?.id || '').trim();
            if (productMapHas(productMap, id)) ids.add(id);
        });
        return Array.from(ids).sort().map((id) => ({ id }));
    }

    function readJsonStorage(key, fallback) {
        try {
            const parsed = JSON.parse(localStorage.getItem(key) || 'null');
            return parsed === null ? fallback : parsed;
        } catch (_) {
            return fallback;
        }
    }

    function writeJsonStorage(key, value) {
        localStorage.setItem(key, JSON.stringify(value));
    }

    return { normalizeCartItems, normalizeWishlistItems, readJsonStorage, writeJsonStorage };
});
