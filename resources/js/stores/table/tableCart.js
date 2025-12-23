import { defineStore } from 'pinia';
import _ from 'lodash';

export const useTableCartStore = defineStore('tableCart', {
    state: () => ({
        lists: [],
        subtotal: 0,
        table: {},
        paymentMethod: null,
    }),
    getters: {
        getLists: (state) => state.lists,
        getSubtotal: (state) => state.subtotal,
        getTable: (state) => state.table,
        getPaymentMethod: (state) => state.paymentMethod,
    },
    actions: {
        async updateCart(payload) {
            try {
                // Update cart logic based on payload
                // Assuming payload contains item details (id, variations, extras, quantity)
                const { id, ...itemData } = payload;
                const existingItemIndex = _.findIndex(this.lists, { id });

                if (existingItemIndex !== -1) {
                    const isMatch = _.isEqual(this.lists[existingItemIndex].item_variations, itemData.item_variations) &&
                        _.isEqual(this.lists[existingItemIndex].item_extras.extras, itemData.item_extras.extras);
                    if (isMatch) {
                        this.lists[existingItemIndex].quantity += itemData.quantity;
                    } else {
                        // Handle case where variations/extras differ (create new item)
                        this.lists.push({ ...itemData, id });
                    }
                } else {
                    this.lists.push({ ...itemData, id });
                }

                this.calculateSubtotal();
            } catch (err) {
                console.error('Error updating cart:', err);
                // Handle error (e.g., display notification)
            }
        },
        setQuantity(payload) {
            const { id, status } = payload;
            const itemIndex = _.findIndex(this.lists, { id });

            if (itemIndex !== -1) {
                if (status === 'increment') {
                    this.lists[itemIndex].quantity++;
                } else if (status === 'decrement') {
                    if (this.lists[itemIndex].quantity === 1) {
                        this.lists.splice(itemIndex, 1);
                    } else {
                        this.lists[itemIndex].quantity--;
                    }
                } else {
                    this.lists[itemIndex].quantity = status;
                }
                this.calculateSubtotal();
            }
        },
        setTable(payload) {
            this.table = payload;
        },
        setPaymentMethod(payload) {
            this.paymentMethod = payload;
        },
        resetCart() {
            this.lists = [];
            this.subtotal = 0;
        },
        resetPaymentMethod() {
            this.paymentMethod = null;
        },
    },
    methods: {
        calculateSubtotal() {
            this.subtotal = _.sumBy(this.lists, (list) => {
                const total = list.convert_price + list.item_variation_total + list.item_extra_total;
                return total * list.quantity;
            });
        },
    },
});
