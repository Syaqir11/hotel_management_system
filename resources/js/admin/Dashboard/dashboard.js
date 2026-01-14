import { createApp } from 'vue'
import Dashboard from './Dashboard.vue'

const element = document.querySelector('#dashboard')

if (element) {
    const dashboardListRoute = element.dataset.dashboardListRoute

    createApp(Dashboard, {
        dashboardListRoute: dashboardListRoute
    }).mount('#dashboard')
}
