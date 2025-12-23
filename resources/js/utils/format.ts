export const humanReadableDate = (isoDate: string|null): string => {
    if(isoDate == null) return "";
    const options: Intl.DateTimeFormatOptions = {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true,
    };
    const date = new Date(isoDate);
    return new Intl.DateTimeFormat('ve-ES', options).format(date);
}

const protocol = window.location.protocol;
const port = window.location.port;
export const linkDomain = (domain: string): string => {
    if (!domain) {
        return `${protocol}//${window.location.hostname}${port ? ':' + port : ''}`;
    }
    return `${protocol}//${domain}${port ? ':' + port : ''}`;
}

export const formatDateEnd = (isoDate: string | null): string => {
    if (isoDate == null) return "";
    const options: Intl.DateTimeFormatOptions = {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
    };
    const date = new Date(isoDate);
    return new Intl.DateTimeFormat('ve-ES', options).format(date);
}
