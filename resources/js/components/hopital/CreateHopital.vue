<template>

        <div class="col-md-7 col-lg-8 form" style="margin-left: 15%;">
        <h1 class="mb-3" align="center">Information de L'Hopital</h1>
        <form class="needs-validation" @submit.prevent="CreateHospital">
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
                svp utilisez un nom valide!!!.
              </div>
            </div>
            <div class="col-md-6">
              <label for="sexe" class="form-label">Region</label>
              <select 
              class="form-select" 
              name="region" 
              id="region"
              placeholder="choisir la region" 
              required
              v-model="region"
              >
                <option value="" >--Selectionnez--</option>
                <option>Ouest</option>
                <option>Centre</option>
              </select>
              <div class="invalid-feedback">
                veuillez choisir la région.
              </div>
            </div>
            <div class="col-md-6">
              <label for="departement" class="form-label">Département</label>
              <select 
              class="form-select" 
              name="departement" 
              id="departement"
              placeholder="choisir le departement" 
              required
              v-model="departement"
              >
                <option value="" >--Selectionnez--</option>
                <option>NDE</option>
                <option>#</option>
              </select>
              <div class="invalid-feedback">
                veuillez choisir le département!!!.
              </div>
            </div>
            <div class="col-md-6">
              <label for="arrondissement" class="form-label">Arrondissement</label>
              <select 
              class="form-select" 
              name="arrondissement" 
              id="arrondissement"
              placeholder="choisir l'arrondissement" 
              required
              v-model="arrondissement"
              >
                <option value="" >--Selectionnez--</option>
                <option>Banganté</option>
                <option>Bazou</option>
              </select>
              <div class="invalid-feedback">
                veuillez choisir l'arrondissement!!!.
              </div>
            </div>
            <hr class="hr-2" />
            <h2 class="alignement">Informations Du Responsable</h2>

            <div class="col-sm-6">
              <label for="responsable" class="form-label">Nom du Responsable</label>
              <input 
              type="text" 
              name="responsable" 
              class="form-control" 
              id="responsable" 
              placeholder="Nom du Responsable de l'hopital" 
              value="" 
              required
              v-model="responsable"
              >
              <div class="invalid-feedback">
                Entrez un prénom valide!!!.
              </div>
            </div>
            <div class="col-md-6">
              <label for="sexe" class="form-label">sexe</label>
              <select 
              class="form-select" 
              name="sexe" 
              id="sexe"
              placeholder="choisir le sexe" 
              required
              v-model="sexe"
              >
                <option value="" >--Selectionnez--</option>
                <option>Masculin</option>
                <option>Feminin</option>
              </select>
              <div class="invalid-feedback">
                veuillez choisir le Sexe!!!.
              </div>
            </div>  
            <div class="col-6">
              <label for="mail" class="form-label">Email <span class="text-body-secondary"></span></label>
              <input 
              type="email" 
              name="emai" 
              class="form-control" 
              id="mail" 
              placeholder="exemple@gmail.com"
              v-model="email"
              >
              <div class="invalid-feedback">
                Ce numéro n'est pas valide!!!.
              </div>
            </div>
            <div class="col-6">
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

          </div>

          <hr class="my-4">

          <button class="w-100 btn btn-outline-success btn-lg " data-mdb-button-init data-mdb-ripple-init type="submit" name="new_student">Creer <i class="bi bi-check-circle"></i></button>
          <p v-if="error" style="color: red;">{{ error }}</p>
          <hr class="my-4">
          
            <RouterLink to="list_hopital">Consulter la liste des Hopitaux</RouterLink>
          
        </form>
      </div>

</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { RouterLink, useRouter } from 'vue-router';

const route = useRouter();
const nom = ref('');
const region = ref('');
const departement = ref('');
const arrondissement = ref('');
const responsable = ref('');
const sexe = ref('');
const email = ref('');
const cni = ref('');
const date_of_birth = ref('');
const place_of_birth = ref('');
const error = ref(null);
const validationErrors = ref(null);


async function CreateHospital() {
  try {
    const response = await axios.post('/api/createhopital', {
      hospital_name: nom.value,
      region: region.value,
      departement: departement.value,
      arrondissement: arrondissement.value,
      responsable_name: responsable.value,
      gender: sexe.value,
      email: email.value,
      date_of_birth: date_of_birth.value,
      place_of_birth: place_of_birth.value,
      national_id: cni.value,
    }, {
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}` //car c'est une route protégé
      }
    })

    console.log('Enregistré:', response.data)
    route.push('/dashboard/list_hopital')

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