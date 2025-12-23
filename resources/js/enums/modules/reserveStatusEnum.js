// Estados de reserva como strings (consistente con la base de datos)
export const RESERVE_STATUS = Object.freeze({
    PENDING: 'pending',
    TO_ASSIGN: 'to_assign',
    CANCELLED: 'cancelled',
    COMPLETED: 'completed',
    EXPIRED: 'expired',
});

// Mantener compatibilidad hacia atrás
export const PENDING = RESERVE_STATUS.PENDING;
export const TO_ASSIGN = RESERVE_STATUS.TO_ASSIGN;
export const CANCELLED = RESERVE_STATUS.CANCELLED;
export const COMPLETED = RESERVE_STATUS.COMPLETED;
export const EXPIRED = RESERVE_STATUS.EXPIRED;

export default RESERVE_STATUS;
