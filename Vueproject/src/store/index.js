import axios from "axios";
import { createStore } from "vuex";
export default createStore({
  state: {
    token: localStorage.getItem("token") || "",
    isAuthenticated: !!localStorage.getItem("token"),
    user: null,
    categories: [],
    new_products: [],
    all_products: [],
    Product_Details: [],
    Tags: [],
    carts: [],
    myorder: [],
    colors: [],
  },
  mutations: {
    UpdateToken(state, token) {
      state.token = token;
      localStorage.setItem("token", token);
    },
    UpdateAuthStatus(state, status) {
      state.isAuthenticated = status;
    },
    SetUser(state, user) {
      state.user = user;
    },
    resetAuth(state) {
      (state.token = ""), (state.isAuthenticated = false), (state.user = null);
      localStorage.removeItem("token");
      delete axios.defaults.headers.common["Authorization"];
    },
    setCategories(state, categories) {
      state.categories = categories;
    },
    setNewProducts(state, new_products) {
      state.new_products = new_products;
    },
    setAllProducts(state, all_products) {
      state.all_products = all_products;
    },
    set_product_details(state, payload) {
      state.Product_Details = payload;
    },
    set_tags(state, Tags) {
      state.Tags = Tags;
    },
    set_carts(state, carts) {
      state.carts = carts;
    },
    set_myorder(state, myorder) {
      state.myorder = myorder;
    },
    set_colors(state, colors) {
      state.colors = colors;
    },
  },
  actions: {
    SetAuthStatus({ commit }, status) {
      commit("UpdateAuthStatus", status);
    },
    SetCustomerToken({ commit }, token) {
      commit("UpdateToken", token);
      commit("UpdateAuthStatus", true);
      axios.defaults.headers.common["Authorization"] = `Bearer ${token}`;
    },
    logout({ commit }) {
      commit("resetAuth");
    },
    FetchUser({ commit }) {
      return axios
        .get("http://127.0.0.1:8000/api/customer/info")
        .then((response) => {
          commit("SetUser", response.data);
          commit("UpdateAuthStatus", true);
        })
        .catch((error) => {
          console.log("user fetching error");
        });
    },
    getCategories({ commit }) {
      return axios
        .get("http://127.0.0.1:8000/api/all/category")
        .then((response) => {
          commit("setCategories", response.data.categories);
        })
        .catch((error) => {
          console.log("categories fetching error");
        });
    },
    getNewProducts({ commit }) {
      return axios
        .get("http://127.0.0.1:8000/api/new/product")
        .then((response) => {
          commit("setNewProducts", response.data.new_products);
        })
        .catch((error) => {
          console.log("categories fetching error");
        });
    },
    getAllProducts({ commit }) {
      return axios
        .get("http://127.0.0.1:8000/api/all/product")
        .then((response) => {
          commit("setAllProducts", response.data.all_products);
        })
        .catch((error) => {
          console.log("Product fetching error");
        });
    },
    Get_details({ commit }, id) {
      axios
        .get(`http://127.0.0.1:8000/api/product/details/${id}`)
        .then((response) => {
          commit("set_product_details", response.data.product_details);
          commit("set_tags", response.data.tags);
        });
    },
    get_carts({ commit }, id) {
      return axios
        .get(`http://127.0.0.1:8000/api/cart/${id}`)
        .then((response) => {
          commit("set_carts", response.data.carts);
        })
        .catch((error) => {
          console.log(error);
        });
    },
    get_myorder({ commit }, id) {
      return axios
        .get(`http://127.0.0.1:8000/api/myorder/${id}`)
        .then((response) => {
          commit("set_myorder", response.data.myorder);
        })
        .catch((error) => {
          console.log(error);
        });
    },
    get_colors({ commit }) {
      return axios
        .get('http://127.0.0.1:8000/api/colors/')
        .then((response) => {
          commit("set_colors", response.data.colors);
        })
        .catch((error) => {
          console.log(error);
        });
    },
  },
  getters: {
    authStatus: (state) => state.isAuthenticated,
    categories: (state) => state.categories,
    new_products: (state) => state.new_products,
    all_products: (state) => state.all_products,
    product_details: (state) => state.Product_Details,
    tags: (state) => state.Tags,
    user: (state) => state.user,
    carts: (state) => state.carts,
    myorder: (state) => state.myorder,
    colors: (state) => state.colors,
  },
});
