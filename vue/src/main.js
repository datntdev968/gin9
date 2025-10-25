import './assets/main.css'

import { createApp } from 'vue'
import { createPinia } from 'pinia'

import App from './App.vue'
import router from './router'
import clickOutside from './directives/clickOutside'

import Antd from 'ant-design-vue'

const app = createApp(App)

app.directive('click-outside', clickOutside)

app.use(createPinia())
app.use(router)
app.use(Antd)

app.provide('APP_CLIENT_URL', import.meta.env.VITE_APP_CLIENT_URL)

app.mount('#app')
