<template>
  <div class="menu-gauche">
    <!-- Overlay mobile -->
    <div 
      v-if="isOpen" 
      class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-lg-none"
      @click="toggleSidebar"
    ></div>

    <!-- Sidebar -->
    <nav 
      class="sidebar bg-white border-end position-fixed top-0 start-0 h-100 p-3"
      :class="isOpen ? 'translate-x-0' : 'translate-x-n100 d-lg-block'"
      

    >
      <h4 class="fw-bold mb-4">
        <RouterLink to="/dashboard/home" style="text-decoration: none;">
        <img src="../../../assets/fond_pnice.png" class="me-2 logo-centrer" alt="Logo" style="width: 90px; height: 60px;" />
        PNICE Responsable
        </RouterLink>
      </h4>

      <ul class="nav flex-column gap-1">
        
        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample1" role="button" aria-expanded="false" aria-controls="multiCollapseExample1">Accueil</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample1">

                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Statistique Du Bureau</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Logs Des Actions Interne</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Notification🔔</span>
                      </RouterLink>
                    </li>
                  </ul>

              </div>
            </div>
          </div>
        </li>

        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample2" role="button" aria-expanded="false" aria-controls="multiCollapseExample2">Citoyens</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample2">
                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Liste Citoyens de ma zone</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Ajouter/Modifier Un Citoyen</span>
                      </RouterLink>
                    </li>
                  </ul>

              </div>
            </div>
          </div>
        </li>

        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample3" role="button" aria-expanded="false" aria-controls="multiCollapseExample3">Actes De Naissances</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample3">
                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Creer un Acte</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Liste d'attente</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Valider Un Acte</span>
                      </RouterLink>
                    </li>
                  </ul>
              </div>
            </div>
          </div>
        </li>

        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample4" role="button" aria-expanded="false" aria-controls="multiCollapseExample4">Actes De Mariages</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample4">
                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Creer un Acte de Mariage</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Liste d'attente</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Valider Un Acte</span>
                      </RouterLink>
                    </li>
                  </ul>
              </div>
            </div>
          </div>
        </li>

        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample5" role="button" aria-expanded="false" aria-controls="multiCollapseExample5">Actes De Décès</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample5">
                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Creer un Acte de Décès</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Liste d'attente</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Valider Un Acte</span>
                      </RouterLink>
                    </li>
                  </ul>
              </div>
            </div>
          </div>
        </li>

        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample8" role="button" aria-expanded="false" aria-controls="multiCollapseExample8">Agents Du Bureau</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample8">
                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Ajouter Un Agent</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Liste Des Agents</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Historique Des Actions D'un Agent</span>
                      </RouterLink>
                    </li>
                  </ul>
              </div>
            </div>
          </div>
        </li> 

        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample8" role="button" aria-expanded="false" aria-controls="multiCollapseExample8">Paramètre Du Bureau</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample8">
                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Informations Du Bureau</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Permissions Local</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/profile">
                        <span>👤</span><span class="ms-2">Mon Profil</span>
                      </RouterLink>
                    </li>
                  </ul>
              </div>
            </div>
          </div>
        </li>        

      </ul>
    </nav>
  </div>
</template>

<script setup>
import { ref, watch } from "vue";

const props = defineProps({
  modelValue: Boolean
});
const emit = defineEmits(["update:modelValue"]);

const isOpen = ref(props.modelValue);

watch(() => props.modelValue, v => isOpen.value = v);

const toggleSidebar = () => {
  isOpen.value = !isOpen.value;
  emit("update:modelValue", isOpen.value);
};
</script>

<style scoped>
.logo-centrer {
  display: block;
  margin-left: 20%;
}
/* Sidebar width */
.sidebar {
  width: 250px;
  transition: transform .3s ease;
  overflow: auto;
}
.sidebar-hidden {
  transform: translateX(-100%);
}

/* Hidden on mobile by default */
.translate-x-n100 {
  transform: translateX(-100%);
}

/* Shown when toggled */
.translate-x-0 {
  transform: translateX(0);
}
.menu-gauche {
  color: blue;
}
@media (max-width: 992px) {
  .sidebar {
    width: 250px;
  }
}
</style>
