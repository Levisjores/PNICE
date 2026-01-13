<template>

        <div class="col-md-7 col-lg-8 form" style="margin-left: 15%;">
        <h1 class="mb-3" align="center">Information du Citoyen</h1>
        <form class="needs-validation" @submit.prevent="CreateCitizen">
          <div class="row g-3">

            <div class="col-6">
              <label for="nom" class="form-label">Nom <span class="text-body-secondary"></span></label>
              <input 
              type="tel"
               name="nom" 
               class="form-control" 
               id="nom" 
               placeholder="first name!!!"
               required
               v-model="nom"
               >
              <div class="invalid-feedback">
                svp utilisez un mail valide!!!.
              </div>
            </div>
            <div class="col-6">
              <label for="prenom" class="form-label">Prenom <span class="text-body-secondary"></span></label>
              <input 
              type="tel"
               name="prenom" 
               class="form-control" 
               id="prenom" 
               placeholder="last name!!!"
               required
               v-model="Prenom"
               >
              <div class="invalid-feedback">
                svp utilisez un mail valide!!!.
              </div>
            </div>
            <div class="col-md-15">
              <label for="sexe" class="form-label">Sexe</label>
              <select 
              class="form-select" 
              name="sexe" 
              id="sexe"
              placeholder="choisir le sexe" 
              required
              v-model="sexe"
              >
                <option selected >choisir</option>
                <option>Masculin</option>
                <option>Feminin</option>
              </select>
              <div class="invalid-feedback">
                veuillez choisir un type de compte!!!.
              </div>
            </div>
            <div class="col-sm-6">
              <label for="date_of_birth" class="form-label">Date de naissance</label>
              <input 
              type="date" 
              name="date_n" 
              class="form-control" 
              id="date_of_birth" 
              max="20" 
              placeholder="date of birth" 
              value="" 
              required
              v-model="date_of_birth"
              >
              <div class="invalid-feedback">
                Entrez un prénom valide!!!.
              </div>
            </div>
            <div class="col-sm-6">
              <label for="place_of_birth" class="form-label">Lieu de naissance</label>
              <input 
              type="text" 
              name="lieu_n" 
              class="form-control" 
              id="place_of_birth" 
              max="20" 
              placeholder="place_of_birth" 
              value="" 
              required
              v-model="place_of_birth"
              >
              <div class="invalid-feedback">
                Entrez un Lieu valide!!!.
              </div>
            </div>
            <div class="col-12">
              <label for="cni" class="form-label">Numero CNI <span class="text-body-secondary"></span></label>
              <input 
              type="tel" 
              name="contact" 
              class="form-control" 
              id="cni" 
              placeholder="Votre numero de CNI"
              v-model="cni"
              >
              <div class="invalid-feedback">
                Ce numéro n'est pas valide!!!.
              </div>
            </div>

          </div>

          <hr class="my-4">

          <button class="w-100 btn btn-outline-success btn-lg" @click="CreateCitizen" data-mdb-button-init data-mdb-ripple-init type="submit" name="new_student">Creer le compte</button>
          <p v-if="error" style="color: red;">{{ error }}fffe</p>
          <hr class="my-4">
          
            <RouterLink to="list_citizens">Consulter la liste des Citoyens</RouterLink>
          
        </form>
      </div>

</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { RouterLink, useRouter } from 'vue-router';

const route = useRouter();
const nom = ref('');
const Prenom = ref('');
const sexe = ref('');
const cni = ref('');
const date_of_birth = ref('');
const place_of_birth = ref('');
const error = ref(null);
const validationErrors = ref(null);
const user = ref(null)

onMounted(async () => {
  try {
    const response = await axios.get('/api/user', {
      headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    })
    user.value = response.data
  } catch (err) {
    console.error('Erreur récupération utilisateur', err)
    route.push('/') // redirige vers login si token invalide
  }
})


async function CreateCitizen() {
  try {
    const response = await axios.post('/api/createcitizen', {
      first_name: nom.value,
      last_name: Prenom.value,
      date_of_birth: date_of_birth.value,
      place_of_birth: place_of_birth.value,
      gender: sexe.value,
      national_id: cni.value,
    }, {
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}` // corrige aussi "Barear"
      }
    })

    console.log('Enregistré:', response.data)
    route.push('/dashboard/list_citizens')

  } catch (err) {
    console.log('Erreur complète:', err.response?.data)
    if (err.response?.status === 422) {
      validationErrors.value = err.response.data.errors
    } else {
      error.value = err.response?.data?.message || err.message
    }
  }
}


</script>

<style scoped>
.form
{
    color: white;
    font-weight: bold;
}
</style>