import { createApp } from 'vue'
import router from '../router'
import App from './App.vue'

const el = document.getElementById('app')

const user = el?.dataset?.user ? JSON.parse(el.dataset.user) : null
console.log(user)
window.__USER__ = user

createApp(App).use(router).mount('#app')
