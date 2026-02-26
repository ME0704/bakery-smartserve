import axios from 'axios'
import appService from "../../services/appService";


export const subscriptions = {
    namespaced: true,
    state: {
        lists: [],
        plans: [],
        hasActive: false,
        page: {},
        pagination: [],
        depthTrees: [],
        show: {},
        temp: {
            temp_id: null,
            isEditing: false,
        },
        simpleList: []
    },
    getters: {
        lists: function (state) {
            return state.lists;
        },
        plans: function (state) {
            return state.plans;
        },
        hasActive: function (state) {
            return state.hasActive;
        },
        show: function (state) {
            return state.show;
        },
        pagination: function (state) {
            return state.pagination
        },
        page: function (state) {
            return state.page;
        },

        temp: function (state) {
            return state.temp;
        },
        depthTrees: function (state) {
            return state.depthTrees;
        },
    },
    actions: {
        depthTrees: function (context) {
            return new Promise((resolve, reject) => {
                axios.get('admin/expense-category/depth-tree').then((res) => {
                    context.commit('depthTrees', res.data.data);
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        lists: function (context, payload) {
            return new Promise((resolve, reject) => {
                let url = 'subscriptions';
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                axios.get(url).then((res) => {
                    if (payload !== undefined) {
                        if (typeof payload.vuex === "undefined" || payload.vuex === true) {
                            context.commit('lists', res.data.data);
                            context.commit('page', res.data.meta);
                            context.commit('pagination', res.data);
                        }
                    }
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        plans: function (context, payload) {
            return new Promise((resolve, reject) => {
                let url = 'subscriptionPlans';
                axios.get(url).then((res) => {
                    context.commit('plans', res.data.data);
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        hasActive: function (context, payload) {
            return new Promise((resolve, reject) => {
                let url = 'has-active';
                axios.get(url).then((res) => {
                    context.commit('hasActive', res.data.data);
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        save: function (context, payload) {
            return new Promise((resolve, reject) => {
                let method = axios.post;
                let url = 'pay';
                method(url, payload).then(res => {
                    context.dispatch('lists', payload.search).then().catch();
                    context.commit('reset');
                    resolve(res.data);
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
                axios.delete(`subscriptions/${payload.id}`).then((res) => {
                    context.dispatch('lists', payload.search).then().catch();
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        show: function (context, payload) {
            return new Promise((resolve, reject) => {
                axios.get(`admin/product/show/${payload}`).then((res) => {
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
                let url = 'subscriptions-export';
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
    },
    mutations: {
        depthTrees: function (state, payload) {
            state.depthTrees = payload;
        },
        lists: function (state, payload) {
            state.lists = payload
        },
        plans: function (state, payload) {
            state.plans = payload
        },
        hasActive: function (state, payload) {
            state.hasActive = payload
        },
        show: function (state, payload) {
            state.show = payload;
        },
        temp: function (state, payload) {
            state.temp.temp_id = payload;
            state.temp.isEditing = true;
        },
        pagination: function (state, payload) {
            state.pagination = payload;
        },
        page: function (state, payload) {
            if (typeof payload !== "undefined" && payload !== null) {
                state.page = {
                    from: payload.from,
                    to: payload.to,
                    total: payload.total
                }
            }
        },
        reset: function (state) {
            state.temp.temp_id = null;
            state.temp.isEditing = false;
        },
    },
}
