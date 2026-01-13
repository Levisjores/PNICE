<template>
  <div class="container mt-4 coloriage">
    <h2 class="mb-4" style="text-align: center; color: white;">Configuration du système</h2>

    <!-- Formulaire de filtres -->
    <div class="card mb-4">
      <div class="card-header">
        <h5>Filtres de Configuration</h5>
      </div>
      <div class="card-body">
        <form @submit.prevent="FilterData">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Région</label>
                <select class="form-control" v-model="option_region">
                  <option value="">-- Sélectionnez une région --</option>
                  <option v-for="R in regions" :key="R.id" :value="R.id">{{ R.nom_region }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Département</label>
                <select class="form-control" v-model="option_department">
                  <option value="">-- Sélectionnez un département --</option>
                  <option v-for="D in departements" :key="D.id" :value="D.id">{{ D.nom_departement }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Arrondissement</label>
                <select class="form-control" v-model="option_arrondissement">
                  <option value="">-- Sélectionnez un arrondissement --</option>
                  <option v-for="A in arrondissements" :key="A.id" :value="A.id">{{ A.nom_arrondissement }}</option>
                </select>
              </div>
            </div>
          </div>
          <div class="alignement mt-3">
            <button type="submit" class="btn btn-outline-success">Afficher</button>
          </div>
        </form>
      </div>
      <p style="color: red; text-align: center;">{{ filter_error }}</p>
    </div>

    <!-- Boutons d'action -->
    <div class="mb-3" style="text-align: center;">
      <button v-if="showRegions" class="btn btn-primary me-2" @click="openForm('region')">Ajouter une région</button>
      <button v-if="showDepartments" class="btn btn-primary me-2" @click="openForm('departement')">Ajouter un département</button>
      <button v-if="showArrondissements" class="btn btn-primary" @click="openForm('arrondissement')">Ajouter un arrondissement</button>
    </div>

    <!-- Tableau dynamique -->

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
                    <h2 class="card-title">{{titreTable}} de {{ objectList }}</h2>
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
          <th scope="col" @click="sortBy('hospital_name')">Nom <span><i class="bi bi-arrow-up"></i><i class="bi bi-arrow-down"></i></span></th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody class="table-group-divider">
        <tr v-if="dataTable.length > 0" v-for="elt in dataTable" :key="elt.id">
          <td scope="row">{{ elt.id }}</td>
          <td v-if="elt.nom_region">{{ elt.nom_arrondissement }}</td>
          <td v-if="elt.nom_departement">{{ elt.nom_departement }}</td>
          <td v-if="elt.nom_arrondissement">{{ elt.nom_arrondissement }}</td>
          <td>
            <button class="btn btn-sm btn-warning me-2" @click="editCitizen(elt)"><span><i class="bi bi-pencil"></i></span></button>
            <button class="btn btn-sm btn-danger" @click="deleteCitizen(elt.id)"><span><i class="bi bi-trash"></i></span></button>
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

    <!-- /Tableau dynamique -->



    <!-- Formulaire modal -->
      <div v-if="showForm" class="modal-backdrop">
      <div class="modal-dialog modal-lg">
        <div class="modal-content p-4">
          <h5>{{ formMode === 'create' ? 'Créer' : 'Modifier' }} {{ currentEntity }}</h5>
          <form @submit.prevent="Save">
            <div class="mb-3">
              <label>Nom :</label>
              <input v-model="nom" type="text" class="form-control" required />
            </div>

            <!-- Champs spécifiques -->
            <div v-if="currentEntity === 'departement'" class="mb-3">
              <label>Région de rattachement :</label>
              <select v-model="region_id" class="form-select" required>
                <option v-for="r in regions" :value="r.id">{{ r.nom_region }}</option>
              </select>
            </div>

            <div v-if="currentEntity === 'arrondissement'" class="mb-3">
              <label>Département de rattachement :</label>
              <select v-model="departement_id" class="form-select" required>
                <option v-for="d in departements" :value="d.id">{{ d.nom_departement }}</option>
              </select>
            </div>

            <div class="d-flex justify-content-end">
                <p v-if="errors">{{ errors }}</p>
              <button type="button" class="btn btn-secondary me-2" @click="closeForm">Annuler</button>
              <button type="submit" class="btn btn-success">Valider</button>
            </div>
          </form>
          <p v-if="formError" style="color: red; text-align: center;">{{ formError }}</p>
        </div>
      </div>
    </div>
    <!-- Formulaire modal -->
  </div>
</template>

<script setup>
import { ScriptTables } from '../../../composables/script_table';
import { onMounted, ref, watch } from 'vue';
import axios from 'axios';
const {
    showRegions,
    showDepartments,
    showArrondissements,
    Showntable,
} = ScriptTables();
const {
    searchQuery,
    sortBy,
    paginatedCitizens,
    currentPage,
    totalPages,
    goToPage,
    prevPage,
    nextPage,

} = ScriptTables();
//les variables de filtre et des données de région, département et arrondissement
const option_region = ref('');
const option_department = ref('');
const option_arrondissement = ref('');
const filter_error = ref('');
const regions = ref([]);
const departements = ref([]);
const arrondissements = ref([]);
const dataTable = ref([]);
const error = ref(null);
const titreTable = ref('');
const objectList = ref('');

// charger les données initiales
async function getRegions() {
  try {
    const response = await axios.get('/api/listregion', {
        headers: {
            Authorization: `Bearer ${localStorage.getItem('token')}`
        }
    });
    regions.value = response.data;
    } catch (error) {
      console.log(error)
    filter_error.value = error.response.data.message
  }
}
async function getDepartements(region_id) {
  try {
    const response = await axios.get('/api/listdepartement/' + region_id, {
        headers: {
            Authorization: `Bearer ${localStorage.getItem('token')}`
        }
    }, {
      params: 
      { 
        region_id: option_region.value 
      }
    });
    departements.value = response.data;
  } catch (error) {
    console.error('Erreur lors du chargement des départements:', error);
    error.value = error.response.data.message || 'Une erreur est survenue lors du chargement des départements.';
}
}
async function getArrondissements(departement_id) {
try {
    const response = await axios.get('/api/listarrondissement/' + departement_id, {
        headers: {
            Authorization: `Bearer ${localStorage.getItem('token')}`
        }
    }, {
      params: 
      { 
        departement_id: option_department.value 
      }
    });
    arrondissements.value = response.data;
} catch (error) {
    console.error('Erreur lors du chargement des arrondissements:', error);
    error.value = error.response.data.message || 'Une erreur est survenue lors du chargement des arrondissements.';
}
}  
onMounted(async () => {
    await getRegions();

});

// Watchers pour charger les départements et arrondissements en fonction des sélections
watch(option_region, async (option_region) => {
    option_department.value = '';
    option_arrondissement.value = '';
    departements.value = [];
    arrondissements.value = [];
    if (option_region) {
        await getDepartements(option_region);
    }
});
watch(option_department, async (option_department) => {
    option_arrondissement.value = '';
    arrondissements.value = [];
    if (option_department) {
        await getArrondissements(option_department);
    }
});

// Fonction pour afficher le tableau en fonction des filtres
async function FilterData() {
    if (!option_region.value && !option_department.value && !option_arrondissement.value) {
        showRegions.value = true;
        showDepartments.value = false;
        showArrondissements.value = false;
        Showntable.value = true;
        titreTable.value = 'Liste des Régions';
        //objectList.value = 'Régions';

        try {
          const response = await axios.get('/api/listregion', {
              headers: {
                  Authorization: `Bearer ${localStorage.getItem('token')}`
              }
          });
          dataTable.value = response.data;
          } catch (error) {
            console.log(error)
          filter_error.value = error.response.data.message
        }
    }
    else if (option_department.value) {
        showArrondissements.value = true;
        showDepartments.value = true;
        showRegions.value = true;
        Showntable.value = true;
        titreTable.value = 'Liste des Arrondissements';
        objectList.value = option_arrondissement.value;
        try {
          const response = await axios.get('/api/listarrondissement/' + departement_id, {
              headers: {
                  Authorization: `Bearer ${localStorage.getItem('token')}`
              }
          }, {
            params: 
            { 
              departement_id: option_department.value 
            }
          });
          arrondissements.value = response.data;
        } catch (error) {
          console.error('Erreur lors du chargement des arrondissements:', error);
          error.value = error.response.data.message || 'Une erreur est survenue lors du chargement des arrondissements.';
        }
    } else if (option_region.value) {
        showDepartments.value = true;
        showArrondissements.value = false;
        showRegions.value = true;
        Showntable.value = true;
        titreTable.value = 'Liste des Départements';
        objectList.value = option_department.value;
          try {
            const response = await axios.get('/api/listdepartement/' + region_id, {
                headers: {
                    Authorization: `Bearer ${localStorage.getItem('token')}`
                }
            }, {
              params: 
              { 
                region_id: option_region.value 
              }
            });
            dataTable.value = response.data;
          } catch (error) {
            console.error('Erreur lors du chargement des départements:', error);
            error.value = error.response.data.message || 'Une erreur est survenue lors du chargement des départements.';
          }
    }

}


// Formulaire modal
const formError = ref('');
const showForm = ref(false);
const currentEntity = ref('');
const formMode = ref('create');
const nom = ref('');
const region_id = ref('');
const departement_id = ref('');
const errors = ref(null);
function openForm(entity, item = null) {
  currentEntity.value = entity
  //nom.value = "Ouest"
  //formMode.value = item ? 'edit' : 'create'
  //formData.value = item ? { ...item } : {}

  showForm.value = true
}
function closeForm() {
  showForm.value = false
  nom.value = ''
  region_id.value = ''
  departement_id.value = ''
  errors.value = null
}
async function Save() {
    try{
        if(nom.value != '' && region_id.value === '' && departement_id.value === ''){
            const response = await axios.post('/api/addregion', {
                nom_region: nom.value,
            },{
                headers: {
                    Authorization: `Bearer ${localStorage.getItem('token')}`
                }
            })
            alert('Information Enregistrée');
            await getRegions()
            closeForm()
        }else if(nom.value != ''  && region_id.value != '' && departement_id.value === ''){
            const response = await axios.post('/api/adddepartement', {
                nom_departement: nom.value,
                region_id: region_id.value,
            },{
                headers: {
                    Authorization: `Bearer ${localStorage.getItem('token')}`
                }
            })
            alert('Information Enregistrée');
            await getDepartements()
            closeForm()
        }else if(nom.value != '' && departement_id.value != ''){
            const response = await axios.post('/api/addarrondissement', {
                nom_arrondissement: nom.value,
                id_departement: departement_id.value,
            },{
                headers: {
                    Authorization: `Bearer ${localStorage.getItem('token')}`
                }
            })
            alert('Information Enregistrée');
            await getArrondissements()
            closeForm()
        }else{
            alert('remplissez les champs nécessaire')
        }
    } catch (err){
        formError.value = err.response?.data?.message || err.message
        console.log(err)
    }
}


</script>

<style scoped>
.modal-backdrop {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.5);
  display: flex; align-items: center; justify-content: center;
}
.coloriage
{
    color: white;
}
</style>