export function productImage(product) {
    const image = product?.image ? String(product.image) : '';

    if (!image || image.includes('placehold.co')) {
        return '/images/sport-login-gear.svg';
    }

    return image.startsWith('http') ? image : `/storage/${image}`;
}

export function money(value) {
    return `$${Number(value || 0).toFixed(2)}`;
}
