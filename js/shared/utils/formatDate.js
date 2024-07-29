export default class FormatDate {
    static format(dateString) {
        if (dateString === '') {
            return null;
        }
        const [day, month, year] = dateString.split('-').map(Number);
        const fullYear = year < 100 ? 2000 + year : year;
        const date = new Date(fullYear, month - 1, day);
        date.setDate(date.getDate() + 1);
        return date.toISOString().slice(0, 10);
    }

    static formatForDatabase(date) {
        if (date.includes('/')) {
            const [month, day, year] = date.split('/');
            return year + '-' + month + '-' + day;
        } else {
            return date;
        }
    }
}

