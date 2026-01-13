<template>
    <div class="card mb-4">
        <div class="card-header">
            <h5>Filtres de recherche</h5>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Région</label>
                            <select name="classe_id" class="form-control" required>
                                <option value="">-- Sélectionnez une classe --</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Département</label>
                            <select name="code_matiere" class="form-control" required>
                                <option value="">-- Sélectionnez une matière --</option>

                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Département</label>
                            <select name="code_matiere" class="form-control" required>
                                <option value="">-- Sélectionnez une matière --</option>

                            </select>
                        </div>
                    </div>
                </div>
                <div class="alignement">
                <button type="submit" class="btn btn-outline-success">Afficher</button>
                </div>
            </form>
        </div>
    </div>
    <hr class="hr-2"></hr>

  <div class="coloriage">

    <!-- Zone de recherche -->
     <div class="col-3">
    <input
      type="text"
      v-model="searchQuery"
      placeholder="Rechercher..."
      class="form-control col-md-2"
    />
    </div>

    <!-- Tableau -->
    <div class="col-md-12 card " >
                        <div class="card-header">
                  <div class="d-flex align-items-center">
                    <h2 class="card-title">Liste Des Citoyen de: </h2>
                    <button style="color: red;" class="btn btn-outline-success btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#addRowModal">
                      <i class="fa fa-plus"></i>
                      <RouterLink 
                      style="" 
                      to="create_citizens"
                      >
                      Ajouter un un Citoyen
                      </RouterLink>
                    </button>
                  </div>
                </div>
    <div class="card-body table-responsive">
    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th @click="sortBy('first_name')">Nom <span>{{ sortIcon('first_name') }}</span></th>
          <th @click="sortBy('last_name')">Prénom <span>{{ sortIcon('last_name') }}</span></th>
          <th @click="sortBy('gender')">Sexe <span>{{ sortIcon('gender') }}</span></th>
          <th @click="sortBy('date_of_birth')">Date de naissance <span>{{ sortIcon('date_of_birth') }}</span></th>
          <th @click="sortBy('place_of_birth')">Lieu de naissance <span>{{ sortIcon('place_of_birth') }}</span></th>
          <th @click="sortBy('national_id')">CNI <span>{{ sortIcon('national_id') }}</span></th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="paginatedCitizens.length > 0" v-for="citizen in paginatedCitizens" :key="citizen.id">
          <td>{{ citizen.first_name }}</td>
          <td>{{ citizen.last_name }}</td>
          <td>{{ citizen.gender }}</td>
          <td>{{ citizen.date_of_birth }}</td>
          <td>{{ citizen.place_of_birth }}</td>
          <td>{{ citizen.national_id }}</td>
          <td>
            <button class="btn btn-sm btn-warning me-2" @click="editCitizen(citizen)">Modifier</button>
            <button class="btn btn-sm btn-danger" @click="deleteCitizen(citizen.id)">Supprimer</button>
          </td>
        </tr>
        <tr v-else>
            <td colspan="7" class="alignement" style="color: red; background-color: lightskyblue;">Pas d'information pour le moment</td>
        </tr>
      </tbody>
    </table>
    </div>
    </div>

    <!-- Pagination -->
    <nav>
      <ul class="pagination">
        <li class="page-item" :class="{ disabled: currentPage === 1 }">
          <button class="page-link" @click="prevPage">Précédent</button>
        </li>
        <li
          class="page-item"
          v-for="page in totalPages"
          :key="page"
          :class="{ active: currentPage === page }"
        >
          <button class="page-link" @click="goToPage(page)">
            {{ page }} / {{totalPages }}
          </button>
        </li>
        <li class="page-item" :class="{ disabled: currentPage === totalPages }">
          <button class="page-link" @click="nextPage">Suivant</button>
        </li>
      </ul>
    </nav>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'

const citizens = ref([])
const searchQuery = ref('')
const sortKey = ref('')
const sortOrder = ref(1)
const currentPage = ref(1)
const pageSize = 5

onMounted(async () => {
  await fetchCitizens()
})

async function fetchCitizens() {
  try {
    const response = await axios.get('/api/getcitizen', {
      headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    })
    citizens.value = response.data
  } catch (err) {
    console.error('Erreur:', err)
  }
}

// Tri
function sortBy(key) {
  if (sortKey.value === key) sortOrder.value = -sortOrder.value
  else { sortKey.value = key; sortOrder.value = 1 }
}
function sortIcon(key) {
  if (sortKey.value !== key) return '↕️'
  return sortOrder.value === 1 ? '⬆️' : '⬇️'
}

// Filtrage
const filteredCitizens = computed(() =>
  citizens.value.filter(c =>
    Object.values(c).some(val =>
      String(val).toLowerCase().includes(searchQuery.value.toLowerCase())
    )
  )
)

// Tri appliqué
const sortedCitizens = computed(() => {
  if (!sortKey.value) return filteredCitizens.value
  return [...filteredCitizens.value].sort((a, b) => {
    if (a[sortKey.value] < b[sortKey.value]) return -1 * sortOrder.value
    if (a[sortKey.value] > b[sortKey.value]) return 1 * sortOrder.value
    return 0
  })
})

// Pagination
const totalPages = computed(() => Math.ceil(sortedCitizens.value.length / pageSize))
const paginatedCitizens = computed(() => {
  const start = (currentPage.value - 1) * pageSize
  return sortedCitizens.value.slice(start, start + pageSize)
})
function goToPage(page) { currentPage.value = page }
function prevPage() { if (currentPage.value > 1) currentPage.value-- }
function nextPage() { if (currentPage.value < totalPages.value) currentPage.value++ }

// Actions
function editCitizen(citizen) {
  // Exemple : rediriger vers une page d'édition
  console.log('Modifier:', citizen)
  // router.push(`/citizens/${citizen.id}/edit`)
}

    //méthode pour la suppréssion
async function deleteCitizen(id) {
  if (!confirm('Voulez-vous vraiment supprimer ce citoyen ?')) return
  try {
    await axios.delete(`/api/deletecitizen/${id}`, {
      headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    })
    citizens.value = citizens.value.filter(c => c.id !== id)
  } catch (err) {
    console.error('Erreur suppression:', err)
  }
}
</script>


<style scoped>
    .alignement
    {
    
        text-align: center;
    }

</style>