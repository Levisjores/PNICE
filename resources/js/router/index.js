import { createRouter, createWebHistory } from 'vue-router'
import Login from '../components/Login.vue'
import Register from '../components/Register.vue'
import Dashboard from '../components/Dashboard.vue'
import Home from '../components/dashboard/Home.vue'


import CreateCitizen from '../components/dashboard/citizens/CreateCitizen.vue';
import ListCitizens from '../components/dashboard/citizens/ListCitizens.vue';

import CreateBirthday from '../components/dashboard/birthday/CreateBirthday.vue';
import ListBirthday from '../components/dashboard/birthday/ListBirthday.vue';

import CreateDead from '../components/dashboard/dead/CreateDead.vue';
import ListeDead from '../components/dashboard/dead/ListeDead.vue';

import CreaetMariage from '../components/dashboard/mariage/CreateMariage.vue';
import ListMariage from '../components/dashboard/mariage/ListMariage.vue';

import ConfigurationSettings  from '../components/dashboard/setting/ConfigurationSettings.vue';
import RolePermission from '../components/dashboard/setting/RolePermission.vue';
import SecuritySetting from '../components/dashboard/setting/SecuritySetting.vue';

import Statistique from '../components/dashboard/vue-globale/Statistique.vue';
import Notification from '../components/dashboard/vue-globale/Notification.vue';
import VueNationale from '../components/dashboard/vue-globale/VueNationale.vue';
import CreateHopital from '../components/hopital/CreateHopital.vue';
import ListeHopital from '../components/hopital/ListeHopital.vue';


const routes = [
  { path: '/', component: Login },
  { path: '/register', component: Register },
  {
    path: '/dashboard',
    component: Dashboard,
    meta: { requiresAuth: true },
    children: [
      { path: 'home', component: Home },
      { path: 'create_citizens', component: CreateCitizen },
      { path: 'list_citizens', component: ListCitizens },
      { path: 'create_birthday', component: CreateBirthday},
      { path: 'list_birthday', component: ListBirthday},
      { path: 'create_dead', component: CreateDead},
      { path: 'list_dead', component: ListeDead},
      { path: 'create_hopital', component: CreateHopital},
      { path: 'list_hopital', component: ListeHopital},
      { path: 'create_mariage', component: CreaetMariage},
      { path: 'list_mariage', component: ListMariage},
      { path: 'National_configuration', component: ConfigurationSettings},
      { path: 'role_and_permission', component: RolePermission},
      { path: 'security_log', component: SecuritySetting},
      { path: 'Notification', component: Notification},
      { path: 'Statistique', component: Statistique},
      { path: 'National_view', component: VueNationale},
    ]
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')
  if (to.meta.requiresAuth && !token) {
    next('/')
  } else {
    next()
  }
})

export default router
