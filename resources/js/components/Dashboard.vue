<template>
	<title>Dashboard</title>
  <div class="d-flex menu-gauche" :class="contentClass">
    
    <!-- Sidebar -->
    <AdminAside v-model="sidebarOpen" v-if="user?.role==='admin'" />
	<RegistrarAside v-model="sidebarOpen" v-else-if="user?.role === 'registrar'" />
	<CitizenAside v-model="sidebarOpen" v-else />
    <!-- Contenu principal -->
    <div class="flex-grow-1" style="margin-left: 250px;">
      
      <!-- Navbar -->
      <Navbar @toggle-sidebar="toggleSidebar" />

      <!-- Zone dynamique -->
      <main class="p-4 zone-dynamique" style="min-height: calc(100vh - 60px);">
        <router-view />
      </main>

    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import AdminAside from "./dashboard/sidebar/AdminAside.vue"
import CitizenAside from "./dashboard/sidebar/CitizenAside.vue";
import RegistrarAside from "./dashboard/sidebar/RegistrarAside.vue";


import Navbar from "./dashboard/Navbar.vue";
import axios from "axios";
import { useRouter } from "vue-router";

const sidebarOpen = ref(true);
const user = ref(null)
const router = useRouter()
onMounted(async () => {
  try {
    const response = await axios.get('/api/user', {
      headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    })
    user.value = response.data
  } catch (err) {
    console.error('Erreur récupération utilisateur', err)
    router.push('/') // redirige vers login si token invalide
  }
})

const toggleSidebar = () => {
  sidebarOpen.value = !sidebarOpen.value;
};

const contentClass = computed(() => {
  return sidebarOpen.value
    ? "flex-grow-1 content-with-sidebar"
    : "flex-grow-1 content-full";
});


</script>

<style>

.zone-dynamique {
  background-image: url('../assets/pl.gif');
  background-repeat: no-repeat;
  background-size: cover;
}

/* Styles pour le contenu avec sidebar */
.content-with-sidebar {
  margin-left: auto; /* Largeur de la sidebar */
  transition: margin-left .3s ease;
}
.content-full {
  margin-left: -250px; /* Cache la sidebar */
  transition: margin-left .3s ease;
} 
/* Responsive */
@media (max-width: 992px) {
  .content-with-sidebar {
	margin-left: 0; /* Sidebar cachée par défaut sur mobile */
  }
  .content-full {
	margin-left: -250px; /* Sidebar cachée */
  }
}

</style>
