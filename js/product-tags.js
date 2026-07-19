(function (root, factory) {
    const api = factory();
    if (typeof module !== 'undefined' && module.exports) {
        module.exports = api;
    }
    if (root) {
        root.LumenoraProductTags = api;
    }
})(typeof window !== 'undefined' ? window : globalThis, function () {
    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function render(tag) {
        if (!tag || typeof tag !== 'object') return '';
        const code = String(tag.code || '').trim().toUpperCase();
        const label = String(tag.label || '').trim();
        if (!label || !/^[A-Z][A-Z0-9_]{1,31}$/.test(code)) return '';
        const modifier = code.toLowerCase().replace(/_/g, '-');
        return `<span class="product-tag product-tag--${modifier}">${escapeHtml(label)}</span>`;
    }

    return { render };
});
