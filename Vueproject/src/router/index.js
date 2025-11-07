import { createWebHistory, createRouter } from "vue-router";

import Homepage from "@/pages/Homepage.vue";
import Shop from "@/pages/Shop.vue";
import ProductDetails from "@/pages/ProductDetails.vue";
import Cart from "@/pages/Cart.vue";
import Checkout from "@/pages/Checkout.vue";
import Profile from "@/pages/Profile.vue";
import Wishlist from "@/pages/Wishlist.vue";
import Register from "@/pages/Register.vue";
import Login from "@/pages/Login.vue";
import store from "@/store";
import Ordersuccess from "@/pages/OrderSuccess.vue";
import MyOder from "@/pages/MyOder.vue";
import ForgotPassword from "@/pages/ForgotPassword.vue";
import PasswordReset from "@/pages/PasswordReset.vue";

const routes = [
  { path: "/", component: Homepage },
  { path: "/shop", component: Shop },
  { path: "/product/details/:id", component: ProductDetails },
  { path: "/cart", component: Cart },
  { path: "/checkout", component: Checkout },
  { path: "/profile", component: Profile, meta: { requireAuth: true } },
  { path: "/wishlist", component: Wishlist },
  { path: "/register", component: Register },
  { path: "/login", component: Login },
  { path: "/Ordersuccess", component: Ordersuccess },
  { path: "/myorder", component: MyOder },
  { path: "/forgot/password", component: ForgotPassword },
  { path: "/password/reset/:token", component: PasswordReset },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to, from, next) => {
  if (to.meta.requireAuth && !store.getters.authStatus) {
    next("/login");
  } else {
    next();
  }
});

export default router;
