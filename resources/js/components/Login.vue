<template>
<section class="h-100 gradient-form" style="background-color: #eee;">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-xl-10">
        <div class="card rounded-3 text-black">
          <div class="row g-0 grid-transparent">
            <div class="col-lg-6 white-part">
              <div class="card-body p-md-5 mx-md-4">

                <div class="text-center">
                  <img src="../assets/fond_pnice.png"
                    style="width: 185px; margin-left: 20%;" alt="logo">
                  <h4 class="mt-1 mb-5 pb-1">PNICE — Le numérique au service d’un Cameroun plus efficace</h4>
                </div>

                <form  @submit.prevent="login">
                  <p>Veuillez vous connecter à votre compte</p>
                  <p v-if="error" style="color: red;">
                    {{ error }}
                  </p>
                  <div data-mdb-input-init class="form-outline mb-4">
                    <input 
                        type="email" 
                        id="form2Example11" 
                        class="form-control"
                        placeholder="Numéro de téléphone ou adresse e-mail" 
                        v-model="email"
                    />
                    <label class="form-label" for="form2Example11">Nom d'utilisateur</label>
                  </div>

                  <div data-mdb-input-init class="form-outline mb-4">
                    <input 
                        type="password" 
                        id="form2Example22" 
                        class="form-control" 
                        placeholder="Mot de passe" 
                        v-model="password"
                    />
                    <label class="form-label" for="form2Example22">Mot de passe</label>
                  </div>

                  <div class="text-center pt-1 mb-5 pb-1">
                    <button data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block fa-lg gradient-custom-2 mb-3" type="submit">Se connecter</button>
                    <a class="text-muted" style="color: red;" href="#!">Mot de passe oublié?</a>
                  </div>

                  <div class="d-flex align-items-center justify-content-center pb-4">
                    <p class="mb-0 me-2">Pas encore de Compte?</p>
                    <RouterLink to="/register" class="btn btn-outline-danger" data-mdb-button-init data-mdb-ripple-init>
                      Creez-en un
                    </RouterLink>
                  </div>

                </form>

              </div>
            </div>
            <div class="col-lg-6 d-flex align-items-center gradient-custom-2">
                <transition name="first" mode="out-in">
                    <div class="text-white px-3 py-4 p-md-5 mx-md-4" v-if="visible">
                        <h4 class="mb-4">Notre Vision & Mission pour le Cameroun</h4>
                        <p class="small mb-0">PNICE est une plateforme numérique conçue pour moderniser et simplifier 
                            les processus administratifs au Cameroun. Grâce à une architecture technologique 
                            robuste et intuitive, notre système offre une expérience fluide, sécurisée et adaptée 
                            aux besoins de chaque utilisateur. Nous mettons l’innovation au cœur de chaque fonctionnalité 
                            afin de garantir une meilleure accessibilité aux services, une transparence accrue et une rapidité 
                            d’exécution incomparable.
                        </p>
                        
                    </div>
                </transition>
                <transition name="second" mode="out-in">
                    <div class="text-white px-3 py-4 p-md-5 mx-md-4" v-if="!visible">
                        <h4 class="mb-4">
                            Pourquoi PNICE transforme l’expérience utilisateur
                        </h4>
                            <p class="small mb-0">
                                Avec PNICE, vous accédez à un environnement digital pensé pour optimiser votre productivité 
                                et renforcer la collaboration entre les acteurs publics et privés. Notre plateforme centralise 
                                les informations essentielles, automatise les tâches critiques et propose des outils intelligents
                                pour faciliter vos démarches au quotidien. En un clic, vous démarrez une nouvelle façon de 
                                travailler : plus simple, plus rapide, et entièrement connectée.
                            </p>
                        
                    </div>
                </transition>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</template>
<script setup>
import { ref } from 'vue';
import axios from 'axios';
import { RouterLink, useRouter } from 'vue-router';

const email = ref('');
const password = ref('');
const error = ref(null);
const router = useRouter();

// Fonction de connexion asynchrone pour gérer l'authentification de l'utilisateur et attendre le backend
async function login() {
  try {
    const response = await axios.post('/api/login', {
      email: email.value,
      password: password.value,
    })
    // Gérer la réponse de connexion réussie
    localStorage.setItem('token', response.data.token); // Stocker le token JWT
    router.push('/dashboard'); // Rediriger vers le tableau de bord après la connexion

    //console.log('Connexion réussie:', response.data);
  } catch (err) {
    // Gérer les erreurs de connexion
    error.value = err.response.data.message || 'An error occurred'; // Message d'erreur convivial
  }
}



// js pour alterner les sections de texte et afficher l'une ou l'autre toutes les 30 secondes
const visible = ref(true);
setInterval(() => {
  visible.value = !visible.value;
}, 30000);
</script>





<style scoped>
.gradient-custom-2 {
/* fallback for old browsers 
background: #6b7fb6;

/* Chrome 10-25, Safari 5.1-6 
background: -webkit-linear-gradient(to right, #248cee, #2d39df, #113bc7, #0400fc);*/


/* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
background: linear-gradient(to right, #248cee, #2d39df, #113bc7, #0400fc);
}
.white-part {
  background: rgb(90, 116, 201);

}

section{
overflow-x: auto;
background-image: url('../assets/pl.gif');
background-repeat: no-repeat;
background-size: cover;
background-position: center center;
}

@media (min-width: 768px) {
.gradient-form {
height: 100vh !important;
}
}
@media (min-width: 769px) {
.gradient-custom-2 {
border-top-right-radius: .3rem;
border-bottom-right-radius: .3rem;
}
}

/* Les effets de transition pour les sections de texte */
.first-enter-active, .first-leave-active {
  transition: opacity 0.5s ease;
  visibility: hidden;
}

.first-enter-from, .first-leave-to {
  opacity: 0;
  visibility: hidden;
}
.second-enter-active, .second-leave-active {
  transition: opacity 0.5s ease;
  visibility: hidden;
}
.second-enter-from, .second-leave-to {
  opacity: 0;
  visibility: hidden;
}

</style>