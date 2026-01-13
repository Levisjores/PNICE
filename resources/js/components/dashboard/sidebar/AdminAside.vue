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
        PNICE Admin
        </RouterLink>
      </h4>

      <ul class="nav flex-column gap-1">
        
        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample1" role="button" aria-expanded="false" aria-controls="multiCollapseExample1"><span><i class="bi bi-speedometer"></i></span> Globale</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample1">

                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/National_view">
                        <span class="ms-2"><i class="bi bi-pie-chart-fill"></i>Vue Globale Nationale</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/Statistique">
                        <span><i class="bi bi-bar-chart-fill"></i></span><span class="ms-2">Statistiques</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/Notification">
                        <span><i class="bi bi-bell-fill"></i></span><span class="ms-2">Notification</span>
                      </RouterLink>
                    </li>
                  </ul>

              </div>
            </div>
          </div>
        </li>

        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample2" role="button" aria-expanded="false" aria-controls="multiCollapseExample2"><span><i class="bi bi-person-lines-fill"></i></span>Citizens</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample2">
                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/list_citizens">
                        <span><i class="bi bi-people-fill"></i></span><span class="ms-2">Liste Citoyen Inscrits</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/create_citizens">
                        <span><i class="bi bi-person-badge"></i></span><span class="ms-2">Import / Export Liste</span>
                      </RouterLink>
                    </li>
                  </ul>

              </div>
            </div>
          </div>
        </li>

        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample3" role="button" aria-expanded="false" aria-controls="multiCollapseExample3"><span><i class="bi bi-person-bounding-box"></i> </span> des Naissances</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample3">
                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/create_birthday">
                        <span><i class="bi bi-gift"></i></span><span class="ms-2">Creer un Acte</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/list_birthday">
                        <span><i class="bi bi-people-fill"></i></span><span class="ms-2">Liste d'attente</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/list_birthday">
                        <span><i class="bi bi-people-fill"></i></span><span class="ms-2">Consulter les actes</span>
                      </RouterLink>
                    </li>
                  </ul>
              </div>
            </div>
          </div>
        </li>

        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample4" role="button" aria-expanded="false" aria-controls="multiCollapseExample4"><span><i class="bi bi-heart-pulse"></i></span> Mariages</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample4">
                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/create_mariage">
                        <span><i class="bi bi-person-hearts"></i></span><span class="ms-2">Creer un Acte de Mariage</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/list_mariage">
                        <span><i class="bi bi-heart-fill"></i> </span><span class="ms-2">Liste d'attente</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/list_mariage">
                        <span><i class="bi bi-heart-fill"></i> </span><span class="ms-2">Consulter les actes</span>
                      </RouterLink>
                    </li>
                  </ul>
              </div>
            </div>
          </div>
        </li>

        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample5" role="button" aria-expanded="false" aria-controls="multiCollapseExample5"><span><i class="bi bi-journal-x"></i></span> des Décès</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample5">
                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/create_dead">
                        <span><i class="bi bi-x-circle"></i></span><span class="ms-2">Creer un Acte de Décès</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/list_dead">
                        <span><i class="bi bi-x-octagon"></i></span><span class="ms-2">Liste d'attente</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/list_dead">
                        <span><i class="bi bi-list"></i></span><span class="ms-2">Consulter les actes</span>
                      </RouterLink>
                    </li>
                  </ul>
              </div>
            </div>
          </div>
        </li>

        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample10" role="button" aria-expanded="false" aria-controls="multiCollapseExample10"><span><i class="bi bi-hospital"></i></span> Hopital</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample10">
                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/create_hopital">
                        <span><i class="bi bi-hospital-fill"></i> </span><span class="ms-2">Enregistrer un Hopital</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/list_hopital">
                        <span><i class="bi bi-list"></i></span><span class="ms-2">Consulter le Liste des Hopitaux</span>
                      </RouterLink>
                    </li>
                  </ul>
              </div>
            </div>
          </div>
        </li>

        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample6" role="button" aria-expanded="false" aria-controls="multiCollapseExample6"><span><i class="bi bi-clipboard-data"></i>  </span> Registraire / Registrar</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample6">
                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/">
                        <span><i class="bi bi-card-list"></i></span><span class="ms-2">Liste des Registraires</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/">
                        <span><i class="bi bi-journal-text"></i> </span><span class="ms-2">Ajouter un Registraire</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/">
                        <span><i class="bi bi-tools"></i> </span><span class="ms-2">Roles et Permissions</span>
                      </RouterLink>
                    </li>
                  </ul>
              </div>
            </div>
          </div>
        </li>

        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample7" role="button" aria-expanded="false" aria-controls="multiCollapseExample7"><span><i class="bi bi-building-fill"></i> </span> Les Bureaux</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample7">
                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/">
                        <span><i class="bi bi-list"></i> </span><span class="ms-2">Liste des Bureaux</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/">
                        <span><i class="bi bi-bank"></i> </span><span class="ms-2">Ajouter un Bureau</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/">
                        <span><i class="bi bi-card-list"></i></span><span class="ms-2">Carte interactive</span>
                      </RouterLink>
                    </li>
                  </ul>
              </div>
            </div>
          </div>
        </li> 
        
        <li class="nav-item">
          <p class="d-inline-flex gap-1">
          <a class="btn btn-toggle-primary" data-bs-toggle="collapse" href="#multiCollapseExample8" role="button" aria-expanded="false" aria-controls="multiCollapseExample8"><span><i class="bi bi-gear-fill"></i></span> Paramètre</a>
          </p>
          <div class="row">
            <div class="col">
              <div class="collapse multi-collapse" id="multiCollapseExample8">
                  <ul class="list-group">
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/National_configuration">
                        <span><i class="bi bi-sliders"></i> </span><span class="ms-2">Configuration du Système</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/role_and_permission">
                        <span><i class="bi bi-tools"></i> </span><span class="ms-2">Gestion des Roles</span>
                      </RouterLink>
                    </li>
                    <li>
                      <RouterLink class="list-group-item list-group-item-action" to="/dashboard/security_log">
                        <span><i class="bi bi-tools"></i> </span><span class="ms-2">Log et Sécurité</span>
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
  background-color: aqua;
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
.menu-gauche .nav {
  color: rgb(0, 17, 255);
  z-index: 1004;
}
@media (max-width: 992px) {
  .sidebar {
    width: 250px;
  }
}
</style>
