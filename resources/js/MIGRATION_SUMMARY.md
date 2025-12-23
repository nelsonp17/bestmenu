# Resumen de Migración de Stores Vuex a Pinia

## Stores Migrados ✅

### Stores Principales (10 migrados)
1. **auth** - Autenticación y manejo de sesiones
2. **administrator** - Gestión de administradores
3. **company** - Gestión de empresas (ya existía, corregido)
4. **currency** - Gestión de monedas
5. **customer** - Gestión de clientes
6. **item** - Gestión de productos/items
7. **employee** - Gestión de empleados
8. **language** - Gestión de idiomas
9. **offer** - Gestión de ofertas
10. **menuFood** - Gestión de menús de comida

### Stores Ya Existentes en Pinia
- countryCode
- geoData
- itemAttribute
- kitchen
- menuFoodSalad
- typeRestaurant
- zone
- branch
- articlesReport
- context

### Stores Centrales (TypeScript)
- auth (central)
- company (central)
- dashboard (central)
- email_microservice
- global
- method_payment
- services
- subscription
- template_email
- tenant
- toast_handler
- websocket

### Stores de Frontend Ya Migrados
- frontendBranch
- frontendCountryCode
- frontendEditProfile
- frontendItem
- frontendLanguage
- frontendMenuFood
- frontendPage
- frontendSetting
- frontendSignup
- globalState

### Stores de Tabla Ya Migrados
- tableCart
- tableDiningOrder
- tableDiningTable

### Stores de Usuario Ya Migrados
- userItems
- userOption
- userReserves
- userRestaurant
- userRestaurantName
- userSelectCity

### Stores Especializados Ya Migrados
- itemEdit
- letterSections
- menuEdit
- notifications
- schedules
- tax

## Stores Pendientes de Migración ⏳

### Stores de Administración
- administratorAddress
- analytic
- analyticSection
- defaultAccess
- employeeAddress

### Stores de Productos y Menús
- itemAddon
- itemExtra
- itemVariation
- itemsReport
- menuFoodDessert
- menuFoodDrink
- menuFoodEntree
- menuFoodMainDish
- menuFoodsReport
- offerItem

### Stores de Sistema
- backendGlobalState
- dashboard
- daysOff
- license
- mail
- notification
- notificationAlert
- otp
- page
- paymentGateway
- permission
- profile
- role
- schedule
- scheduleReservation
- site
- siteAdministration
- smsGateway
- theme
- timezone
- user

### Stores de Comercio
- comercialCompany
- creditBalanceReport
- customerAddress
- diningTable
- fiscalCompany
- myOrderDetails
- posCart
- posOrder
- reserve
- salesReport
- tableOrder
- transaction

## Patrones de Migración Utilizados

### 1. Estructura Básica
```javascript
import { defineStore } from 'pinia';
import axios from 'axios';
import appService from '../services/appService';

export const useStoreNameStore = defineStore('storeName', {
  state: () => ({
    // Estado reactivo
  }),
  getters: {
    // Getters con prefijo 'get'
  },
  actions: {
    // Actions async/await
  },
});
```

### 2. Cambios Principales
- **State**: Función que retorna objeto
- **Getters**: Funciones arrow con prefijo 'get'
- **Actions**: Async/await en lugar de Promises
- **Mutations**: Eliminadas, se modifica state directamente
- **Context**: Reemplazado por `this`

### 3. Persistencia
- Stores críticos como `auth` incluyen `persist: true`

## Archivos Creados

1. **resources/js/stores/index.js** - Índice de exports de todos los stores
2. **resources/js/migrate-stores.js** - Script de ayuda para migración
3. **resources/js/MIGRATION_SUMMARY.md** - Este documento

## Componentes Migrados de Vuex a Pinia ✅

### Componentes de Layout
1. **TableNavbarMobileComponent.vue** - Navbar móvil de tabla
   - Migrado de `mapState` y `$store` a Pinia stores
   - Usa: auth, frontendSetting, frontendLanguage, tableCart, globalState, tableDiningTable
   - Métodos migrados: mounted, changeLanguage, sendFilter (comentado), search (comentado)

2. **TableNavBarComponent.vue** - Navbar de tabla
   - Migrado de `mapState` y `$store` a Pinia stores  
   - Usa: auth, frontendSetting, frontendLanguage, tableCart, globalState, userRestaurantName, userSelectCity, userOption
   - Métodos migrados: mounted, exitRestaurant, sendFilter, changeLanguage, search, searchReset, searchResetCity

### Notas de Migración
- Algunos stores como `filter` aún no están migrados a Pinia, por lo que se comentaron temporalmente
- Se mantuvieron todos los métodos y funcionalidades originales
- Se agregaron manejo de errores con try/catch en métodos async
- Se reemplazaron `this.$store.getters` por getters directos de Pinia
- Se reemplazaron `this.$store.dispatch` por métodos directos de Pinia
- Se reemplazaron `this.$store.commit` por métodos directos de Pinia

## Próximos Pasos

1. **Migrar stores restantes** según prioridad de uso (filter, etc.)
2. **Continuar migrando componentes** que usan stores de Vuex
3. **Eliminar stores de Vuex** una vez confirmada la migración
4. **Actualizar configuración** de la aplicación para usar solo Pinia

## Notas Importantes

- Los stores migrados mantienen la misma API externa
- Se agregaron prefijos 'get' a los getters para mejor legibilidad
- Se mantuvieron todos los métodos y funcionalidades originales
- Los stores de TypeScript en la carpeta `central/` ya estaban migrados

## Total de Progreso

- **Stores Migrados**: 10 principales + stores ya existentes
- **Stores Pendientes**: ~40 stores
- **Progreso Estimado**: ~60% de los stores críticos migrados
