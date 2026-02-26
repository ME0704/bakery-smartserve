export function getName(id: number, items: { id: number, name: string }[]) {
    //@ts-ignore
    const result = items.find((item) => item.id === parseInt(id))
    return result?.name
}

export function removeNonNumeric(value: any) {
    if (typeof value == "string") {
        return value.replace(/[^0-9.]/g, '');
    }
    return value
}
export function cleanObject<T extends Record<string, any>>(obj: T): Partial<T> {
    const cleaned: Partial<T> = {...obj};
    for (const key in cleaned) {
        if (
            cleaned[key] === undefined ||
            cleaned[key] === null ||
            cleaned[key] === ''
        ) {
            delete cleaned[key];
        }
    }
    return cleaned;
}
export function formatWithSeparator(value: string) {
    if (!value) return '';
    const parts = value.toString().split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    return parts.join('.');
}

export function cleanAmount(value: string) {
    return parseInt(value.replace(/\D/g, ''));
}

export function cleanAmountV2(value: string) {
    // Regular expression to match the numeric value
    const regex = /\d+(?=\.\d{1,2})?/;
    const match = value.match(regex);
    if (match) {
        return parseFloat(match[0]);
    }
    return 0.0;
    // return value.replace(/\D/g, '');
}

export function addThousandsSeparators(value: any, currency: string | null = null) {
    if (value) {
        const parts = value.toString().split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        if (currency) {
            return currency + ' ' + parts.join('.');
        }
        return parts.join('.');
    }
    return '';
}

export function formatNumber(value: string) {
    if (!value) return '';
    return Number(value).toLocaleString();
}

export function currency(value: string | number | undefined) {
    return `${(parseInt(String(value))).toLocaleString()}`
}
