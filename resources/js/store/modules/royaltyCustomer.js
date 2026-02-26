import axios from 'axios'
import appService from "../../services/appService";

export const royaltyCustomer = {
    namespaced: true,
    state: {
        lists: [],
        page: {},
        pagination: [],
        show: {},
        temp: {
            temp_id: null,
            isEditing: false,
        },
        simpleList: [],
        myOrders: [],
        qrCode: '',
        myOrdersFrontend: [],
        exchangeRate: {},
        pointsLog: [],
        orderPage: {},
        orderPagination: [],
    },
    getters: {
        lists: function (state) {
            return state.lists;
        },
        show: function (state) {
            return state.show;
        },
        qrCode: function (state) {
            return state.qrCode;
        },
        exchangeRate: function (state) {
            return state.exchangeRate;
        },
        pagination: function (state) {
            return state.pagination
        },
        page: function (state) {
            return state.page;
        },
        myOrders: function (state) {
            return state.myOrders;
        },
        myOrdersFrontend: function (state) {
            return state.myOrdersFrontend;
        },
        pointsLog: function (state) {
            return state.pointsLog;
        },
        orderPagination: function (state) {
            return state.orderPagination;
        },
        orderPage: function (state) {
            return state.orderPage;
        },

        temp: function (state) {
            return state.temp;
        },
    },
    actions: {
        lists: function (context, payload) {
            return new Promise((resolve, reject) => {
                let url = 'royaltyCustomers';
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                axios.get(url).then((res) => {
                    if (typeof payload?.vuex === "undefined" || payload?.vuex === true) {
                        context.commit('lists', res.data.data);
                        context.commit('page', res.data.meta);
                        context.commit('pagination', res.data);
                    }
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        qrCode: function (context, payload) {
            return new Promise((resolve, reject) => {
                let url = 'qr-code';
                axios.get(url).then((res) => {
                    if (typeof payload?.vuex === "undefined" || payload?.vuex === true) {
                        context.commit('qrCode', res.data.data);
                    }
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        exchangeRate: function (context, payload) {
            return new Promise((resolve, reject) => {
                let url = 'admin/royaltyExchangeRate';
                axios.get(url).then((res) => {
                    if (typeof payload?.vuex === "undefined" || payload?.vuex === true) {
                        context.commit('qrCode', res.data.data);
                    }
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        save: function (context, payload) {
            return new Promise((resolve, reject) => {
                let method = axios.post;
                let url = 'admin/royaltyCustomers';
                if (this.state['royaltyCustomer'].temp.isEditing) {
                    // method = axios.put;
                    // payload.form.append('_method', 'PUT')
                    payload.form._method = 'PUT'
                    url = `admin/royaltyCustomers/${this.state['royaltyCustomer'].temp.temp_id}`;
                }
                method(url, payload.form).then(res => {
                    context.dispatch('lists', payload.search).then().catch();
                    context.commit('reset');
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        saveEchanageRate: function (context, payload) {
            return new Promise((resolve, reject) => {
                let method = axios.post;
                payload._method = 'PUT'
                const url = `admin/royaltyExchangeRate/1}`;
                console.log(payload)
                method(url, payload).then(res => {
                    context.dispatch('exchangeRate', payload.search).then().catch();
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        saveFrontend: function (context, payload) {
            return new Promise((resolve, reject) => {
                let method = axios.post;
                let url = 'royaltyCustomers';
                if (this.state['royaltyCustomer'].temp.isEditing) {
                    // method = axios.put;
                    // payload.form.append('_method', 'PUT')
                    payload.form._method = 'PUT'
                    url = `royaltyCustomers/${this.state['royaltyCustomer'].temp.temp_id}`;
                }
                method(url, payload.form).then(res => {
                    // context.dispatch('lists', payload.search).then().catch();
                    context.commit('reset');
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        earnPoints: function (context, payload) {
            return new Promise((resolve, reject) => {
                let method = axios.post;
                const id = payload.form.get('id');
                const url = `admin/royaltyCustomers/earn-points/${id}`;
                method(url, payload.form).then(res => {
                    context.dispatch('show', id).then().catch();
                    context.commit('reset');
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        edit: function (context, payload) {
            context.commit('temp', payload);
        },
        destroy: function (context, payload) {
            return new Promise((resolve, reject) => {
                axios.delete(`admin/royaltyCustomers/${payload.id}`).then((res) => {
                    context.dispatch('lists', payload.search).then().catch();
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        show: function (context, payload) {
            return new Promise((resolve, reject) => {
                axios.get(`admin/royaltyCustomers/${payload}`).then((res) => {
                    context.commit('show', res.data.data);
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        showFrontend: function (context, payload) {
            return new Promise((resolve, reject) => {
                axios.get(`royaltyCustomers/${payload}`).then((res) => {
                    context.commit('show', res.data.data);
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        reset: function (context) {
            context.commit('reset');
        },
        export: function (context, payload) {
            return new Promise((resolve, reject) => {
                let url = 'expense-categories-export';
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                axios.get(url, {responseType: 'blob'}).then((res) => {
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        myOrders: function (context, payload) {
            return new Promise((resolve, reject) => {
                let url = `admin/royaltyCustomers/my-orders/${payload.id}`;
                if (payload.search) {
                    url = url + appService.requestHandler(payload.search);
                }
                axios.get(url).then((res) => {
                    if (typeof payload.vuex === "undefined" || payload.vuex === true) {
                        context.commit("myOrders", res.data.data);
                        context.commit("orderPage", res.data.meta);
                        context.commit("orderPagination", res.data);
                    }
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        myOrdersFrontend: function (context, payload) {
            return new Promise((resolve, reject) => {
                let url = `royaltyCustomers/my-orders/${payload.id}`;
                if (payload.search) {
                    url = url + appService.requestHandler(payload.search);
                }
                axios.get(url).then((res) => {
                    if (typeof payload.vuex === "undefined" || payload.vuex === true) {
                        context.commit("myOrders", res.data.data);
                        context.commit("orderPage", res.data.meta);
                        context.commit("orderPagination", res.data);
                    }
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        pointsLog: function (context, payload) {
            return new Promise((resolve, reject) => {
                let url = `points-log/${payload.id}`;
                if (payload.search) {
                    url = url + appService.requestHandler(payload.search);
                }
                axios.get(url).then((res) => {
                    if (typeof payload.vuex === "undefined" || payload.vuex === true) {
                        context.commit("pointsLog", res.data.data);
                        context.commit("orderPage", res.data.meta);
                        context.commit("orderPagination", res.data);
                    }
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
    },
    mutations: {
        lists: function (state, payload) {
            state.lists = payload
        },
        qrCode: function (state, payload) {
            state.qrCode = payload
        },
        exchangeRate: function (state, payload) {
            state.exchangeRate = payload
        },
        pagination: function (state, payload) {
            state.pagination = payload;
        },
        myOrders: function (state, payload) {
            state.myOrders = payload;
        },
        myOrdersFrontend: function (state, payload) {
            state.myOrdersFrontend = payload;
        },

        pointsLog: function (state, payload) {
            state.pointsLog = payload;
        },
        orderPagination: function (state, payload) {
            state.orderPagination = payload;
        },
        orderPage: function (state, payload) {
            if (typeof payload !== "undefined" && payload !== null) {
                state.orderPage = {
                    from: payload.from,
                    to: payload.to,
                    total: payload.total,
                };
            }
        },
        page: function (state, payload) {
            if (typeof payload !== "undefined" && payload !== null) {
                state.page = {
                    from: payload.from,
                    to: payload.to,
                    total: payload.total,
                };
            }
        },
        show: function (state, payload) {
            state.show = payload;
        },
        temp: function (state, payload) {
            state.temp.temp_id = payload;
            state.temp.isEditing = true;
        },
        reset: function (state) {
            state.temp.temp_id = null;
            state.temp.isEditing = false;
        },
    },
}
