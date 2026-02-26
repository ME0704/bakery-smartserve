import axios from 'axios'


export const company = {
    namespaced: true,
    state: {
        lists: [],
        headerHeight: 20,
        imageHeight: 0
    },

    getters: {
        lists: function (state) {
            return state.lists;
        },
        headerHeight: function (state) {
            return state.headerHeight;
        }
        ,
        imageHeight: function (state) {
            return state.imageHeight;
        }
    },

    actions: {
        lists: function (context) {
            return new Promise((resolve, reject) => {
                axios.get('company').then((res) => {
                    context.commit('lists', res.data.data);
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        },
        setHeaderHeight: function (context, payload) {
            context.commit('headerHeight', payload)
        },
        setImageHeight: function (context, payload) {
            context.commit('imageHeight', payload)
        },
        save: function (context, payload) {
            return new Promise((resolve, reject) => {
                axios.put(`/admin/setting/company`, payload).then(res => {
                    context.commit('lists', payload);
                    resolve(res);
                }).catch((err) => {
                    reject(err);
                });
            });
        }
    },

    mutations: {
        lists: function (state, payload) {
            state.lists = payload
        },
        headerHeight: function (state, payload) {
            state.headerHeight = payload
        }, imageHeight: function (state, payload) {
            state.imageHeight = payload
        }
    },
}
