import { createApp } from "vue";
import { createPinia } from "pinia";
import App from "./spa/App.vue";
import router from "./spa/router/index.js";
import "../css/spa.css";

const app = createApp(App);

app.use(createPinia());
app.use(router);

app.mount("#spa-app");
