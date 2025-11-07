import "./assets/main.css";

import { createApp } from "vue";
import App from "./App.vue";
import store from "./store";

import router from "./router";
import VueAwesomePaginate from "vue-awesome-paginate";
import "vue-awesome-paginate/dist/style.css";

import VueSweetalert2 from "vue-sweetalert2";
import "sweetalert2/dist/sweetalert2.min.css";

const app = createApp(App);
app.use(router);
app.use(VueAwesomePaginate);
app.use(VueSweetalert2);
app.use(store);
app.mount("#app");
