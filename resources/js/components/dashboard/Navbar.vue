<template>
  <nav class="navbar navbar-light bg-white shadow-sm px-3 menu-haut">
    
    <!-- Bouton toggle pour mobile -->
<button class="btn btn-outline-primary btn-close" @click="$emit('toggle-sidebar')" aria-label="Close">
  
</button>

<!--☰ <div data-bs-theme="dark">
  <button type="button" class="btn-close" aria-label="Close"></button>
  <button type="button" class="btn-close" disabled aria-label="Close"></button>
</div> -->
    <span class="navbar-brand mb-0 h1 ms-2 ">Tableau de Bord Admin de PNICE</span>

    <div class="d-flex align-items-center gap-3 ms-auto">
      <button class="btn btn-light"><span><i class="bi bi-bell-fill"></i></span> Notifications</button>
      <div class="dropdown">
        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <span><i class="bi bi-person-lines-fill"></i></span><span> {{ user?.name }}</span>
        </button>
        <ul class="dropdown-menu">
          <li><button type="button" class="dropdown-item" href="#">{{ user?.email }}</button></li>
          <li><a class="dropdown-item bi bi-person-fill" href="#"> Profil</a></li>
          <li><a class="dropdown-item " href="#" @click.prevent="logout">Déconnexion</a></li>
        </ul>
      </div>
      
    </div>

  </nav>
</template>

<script setup>
import { useRouter, RouterLink } from 'vue-router'
import axios from 'axios'
import { ref, onMounted } from 'vue'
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

function logout() {
  axios.post('/api/logout', {}, {
    headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
  }).finally(() => {
    localStorage.removeItem('token')
    router.push('/')
  })
}
</script>

<style scoped>
@media (max-width: 992px) {
  .menu-haut {
    margin-left: 0 !important;
    display: flex;
  }
}
</style>