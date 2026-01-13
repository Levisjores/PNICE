<template>
    <div class="card mb-4">
        <div class="card-header">
            <h5>Filtres de recherche</h5>
        </div>
        <div class="card-body">
            <form @submit.prevent="FilterData">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Région</label>
                            <select name="classe_id" class="form-control" v-model="filter_region">
                                <option value="">-- Sélectionnez une région --</option>
                                <option>Ouest</option>
                                <option>Centre</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Département</label>
                            <select name="code_matiere" class="form-control" v-model="filter_department">
                                <option value="">-- Sélectionnez un département --</option>
                                <option>NDE</option>
                                <option>Haut-Nkam</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Département</label>
                            <select name="code_matiere" class="form-control" v-model="filter_arrondissement">
                                <option value="">-- Sélectionnez un arrondissement --</option>
                                <option>Banganté</option>
                                <option>Bazou</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="alignement">
                <button type="submit" class="btn btn-outline-success">Afficher</button>
                </div>
            </form>
        </div>
        <p style="color: red; text-align: center;">{{ filter_error }}</p>
    </div>
    <hr class="hr-2"></hr>

  <div class="coloriage" v-if="Showntable">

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
    <div class="col-md-12 card "  >
                        <div class="card-header">
                  <div class="d-flex align-items-center">
                    <h2 class="card-title">Liste Des Hopitaux de: {{ filter_arrondissement }}</h2>
                    <button style="color: red;" class="btn btn-outline-success btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#addRowModal">
                      <i class="fa fa-plus"></i>
                      <RouterLink 
                      style="" 
                      to="create_hopital"
                      >
                      Ajouter un Hopital
                      </RouterLink>
                    </button>
                  </div>
                </div>
    <div class="card-body table-responsive">
    <table class="table table-hover table-success">
      <thead>
        <tr>
          <th scope="col">#</th>
          <th scope="col" @click="sortBy('hospital_name')">Nom_Hopital <span><i class="bi bi-arrow-up"></i><i class="bi bi-arrow-down"></i></span></th>
          <th @click="sortBy('responsable_name')">Nom_Responsable <span><i class="bi bi-arrow-up"></i><i class="bi bi-arrow-down"></i></span></th>
          <th @click="sortBy('gender')">Sexe <span><i class="bi bi-arrow-up"></i><i class="bi bi-arrow-down"></i></span></th>
          <th @click="sortBy('date_of_birth')">Date de naissance <span><i class="bi bi-arrow-up"></i><i class="bi bi-arrow-down"></i></span></th>
          <th @click="sortBy('place_of_birth')">Lieu de naissance <span><i class="bi bi-arrow-up"></i><i class="bi bi-arrow-down"></i></span></th>
          <th @click="sortBy('national_id')">CNI <span><i class="bi bi-arrow-up"></i><i class="bi bi-arrow-down"></i></span></th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody class="table-group-divider">
        <tr v-if="paginatedCitizens.length > 0" v-for="citizen in paginatedCitizens" :key="citizen.id">
          <td scope="row">{{ citizen.id }}</td>
          <td>{{ citizen.hospital_name }}</td>
          <td>{{ citizen.responsable_name }}</td>
          <td>{{ citizen.gender }}</td>
          <td>{{ citizen.date_of_birth }}</td>
          <td>{{ citizen.place_of_birth }}</td>
          <td>{{ citizen.national_id }}</td>
          <td>
            <button class="btn btn-sm btn-warning me-2" @click="editCitizen(citizen)"><span><i class="bi bi-pencil"></i></span></button>
            <button class="btn btn-sm btn-danger" @click="deleteCitizen(citizen.id)"><span><i class="bi bi-trash"></i></span></button>
          </td>
        </tr>
        <tr v-else>
            <td colspan="8 " class="alignement" style="color: red; background-color: lightskyblue;">Pas d'information pour le moment</td>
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
            <span class="btn-link">{{ page }} </span>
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
    import axios from 'axios'
  import { ScriptTables } from '../../composables/script_table.js';

  const {
    goToPage,
    prevPage,
    nextPage,
    totalPages,
    paginatedCitizens,
    currentPage,
    sortedCitizens,
    pageSize,
    filteredCitizens,
    sortBy,
    hopital,
    searchQuery,
    sortKey,
    sortOrder,
    Showntable,
    route,
    filter_region,
    filter_department,
    filter_arrondissement,
    filter_error,                                  
} = ScriptTables();
  
//const filter_arrondissement = ref('');

async function FilterData() {
  try{
  const response = await axios.get('/api/listhopital', {
    params: {
      region: filter_region.value,
      departement: filter_department.value,
      arrondissement: filter_arrondissement.value,
    }
  },{
    headers: { Authorization: `Bearer ${localStorage.getItem('token')}`}
  })
  hopital.value = response.data
  Showntable.value = true;
  } catch(err){
    filter_error.value = err.response?.data?.message || err.message
  }
}
// Actions
function editCitizen(citizen) {
  // Exemple : rediriger vers une page d'édition
  console.log('Modifier:', citizen)
  // router.push(`/citizens/${citizen.id}/edit`)
}

    //méthode pour la suppréssion
async function deleteCitizen(id) {
  if (!confirm('Voulez-vous vraiment supprimer cet Hopital ?')) return
  try {
    await axios.delete(`/api/deletehopital/${id}`, {
      headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    })
    hopital.value = hopital.value.filter(c => c.id !== id)
  } catch (err) {
    console.error('Erreur suppression:', err)
  }
}
</script>


<style>
    .alignement
    {
    
        text-align: center;
    }

</style>