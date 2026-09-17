import { defineStore } from "pinia";
import InvoiceService from "@/services/invoiceService";

export const useInvoiceStore = defineStore("invoices", {

    state: () => ({

        invoices: [],

        invoice: null,

        loading: false,

        error: null,

    }),


    getters: {

        invoiceCount: (state) =>
            state.invoices.length,

    },


    actions: {

        /*
        |--------------------------------------------------------------------------
        | FETCH INVOICES
        |--------------------------------------------------------------------------
        */

        async fetchInvoices() {

            this.loading = true;
            this.error = null;

            try {

                const response =
                    await InvoiceService.fetchInvoices();

                this.invoices =
                    Array.isArray(response)
                        ? response
                        : [];

                return this.invoices;

            } catch (error) {

                this.error =
                    error.response?.data?.message
                    ||
                    error.message
                    ||
                    "Failed to load invoices.";

                throw error;

            } finally {

                this.loading = false;
            }
        },


        /*
        |--------------------------------------------------------------------------
        | GET ONE
        |--------------------------------------------------------------------------
        */

        async getInvoice(id) {

            this.loading = true;
            this.error = null;

            try {

                const response =
                    await InvoiceService.getInvoice(id);

                this.invoice =
                    response;

                return response;

            } catch (error) {

                this.error =
                    error.response?.data?.message
                    ||
                    error.message
                    ||
                    "Failed to load invoice.";

                throw error;

            } finally {

                this.loading = false;
            }
        },


        /*
        |--------------------------------------------------------------------------
        | CREATE
        |--------------------------------------------------------------------------
        */

        async createInvoice(payload) {

            this.loading = true;
            this.error = null;

            try {

                const response =
                    await InvoiceService.createInvoice(
                        payload
                    );

                this.invoice =
                    response;

                this.invoices.unshift(
                    response
                );

                return response;

            } catch (error) {

                this.error =
                    error.response?.data?.message
                    ||
                    error.message
                    ||
                    "Failed to create invoice.";

                throw error;

            } finally {

                this.loading = false;
            }
        },


        /*
        |--------------------------------------------------------------------------
        | UPDATE
        |--------------------------------------------------------------------------
        */

        async updateInvoice(
            id,
            payload
        ) {

            this.loading = true;
            this.error = null;

            try {

                const response =
                    await InvoiceService.updateInvoice(
                        id,
                        payload
                    );

                this.invoice =
                    response;

                const index =
                    this.invoices.findIndex(
                        invoice =>
                            Number(invoice.id)
                            ===
                            Number(id)
                    );


                if (index !== -1) {

                    this.invoices[index] =
                        response;
                }


                return response;

            } catch (error) {

                this.error =
                    error.response?.data?.message
                    ||
                    error.message
                    ||
                    "Failed to update invoice.";

                throw error;

            } finally {

                this.loading = false;
            }
        },


        /*
        |--------------------------------------------------------------------------
        | PAYMENT STATUS
        |--------------------------------------------------------------------------
        */

        async getPaymentStatus(id) {

            try {

                return await InvoiceService
                    .getPaymentStatus(id);

            } catch (error) {

                this.error =
                    error.response?.data?.message
                    ||
                    error.message
                    ||
                    "Failed to check payment status.";

                throw error;
            }
        },


        /*
        |--------------------------------------------------------------------------
        | DELETE
        |--------------------------------------------------------------------------
        */

        async deleteInvoice(id) {

            this.loading = true;
            this.error = null;

            try {

                await InvoiceService.deleteInvoice(
                    id
                );

                this.invoices =
                    this.invoices.filter(
                        invoice =>
                            Number(invoice.id)
                            !==
                            Number(id)
                    );

                if (
                    this.invoice &&
                    Number(this.invoice.id)
                    ===
                    Number(id)
                ) {

                    this.invoice = null;
                }

                return true;

            } catch (error) {

                this.error =
                    error.response?.data?.message
                    ||
                    error.message
                    ||
                    "Failed to delete invoice.";

                throw error;

            } finally {

                this.loading = false;
            }
        },
    },
});