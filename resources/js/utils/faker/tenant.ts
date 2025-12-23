import { fakerDE as faker } from '@faker-js/faker';

export const generarDNI = () => {
    const numero = faker.number.int({ min: 10000000, max: 99999999 });
    const letras = 'TRWAGMYFPDXBNJZSQVHLCKE';
    const letra = letras[numero % 23];
    return `${numero}${letra}`;
}

export const generateTenant = (listDomain:any, listCountry:any) => {
    return {
        //id: faker.string.uuid(),
        //domain: faker.internet.domainName(),

        id: faker.company.name(),
        selectDomain: faker.helpers.arrayElement(listDomain) as any,
        domain: faker.internet.domainWord(),
        emailAdmin: faker.internet.email(),

        // restaurant
        dniNif: generarDNI(),
        contact: faker.person.fullName(),
        // phone: faker.phone.number(),
        phone: faker.phone.number(({ style: 'national' })),
        email: faker.internet.email(),
        name: faker.company.name(),
        country: faker.helpers.arrayElement(listCountry) as any,
        address: faker.location.streetAddress({ useFullAddress: true }),
        zip_code: faker.location.zipCode(),

        // avanzado
        status: faker.helpers.arrayElement(['PENDING']),
    };
}

export const selectElem = (list:any) => {
    return faker.helpers.arrayElement(list) as any;
}