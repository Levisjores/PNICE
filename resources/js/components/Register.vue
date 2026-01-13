<template>
<!-- Section: Design Block -->
<section class="text-center text-lg-start">
  <!-- Jumbotron -->
  <div class="container py-4">
    <div class="row g-0 align-items-center">
      <div class="col-lg-6 mb-5 mb-lg-0">
        <div class="card cascading-right bg-body-tertiary" style="
            backdrop-filter: blur(30px);
            ">
          <div class="card-body p-5 shadow-5 text-center">
            <h2 class="fw-bold mb-5">PNICE - Register</h2>
            <form @submit.prevent="registerUser">
              <!-- 2 column grid layout with text inputs for the first and last names -->
              <p v-if="error" style="color: red;">
                {{ error }}
              </p>
              <div class="row">
                <div class="mb-4">
                  <div data-mdb-input-init class="form-outline">
                    <input 
                        type="text" 
                        id="form3Example2" 
                        class="form-control" 
                        placeholder="entrez votre nom complet ici!!!"
                        v-model="name" 
                    />
                    <label class="form-label" for="form3Example2">Last name</label>
                  </div>
                </div>
              </div>

              <!-- Email input -->
              <div data-mdb-input-init class="form-outline mb-4">
                <input 
                    type="email" 
                    id="form3Example3" 
                    class="form-control" 
                    placeholder="entrez votre email ici!"
                    v-model="email"
                />
                <label class="form-label" for="form3Example3">Email address</label>
              </div>

              <!-- Password input -->
              <div data-mdb-input-init class="form-outline mb-4">
                <input 
                    type="password" 
                    id="form3Example4" 
                    class="form-control" 
                    placeholder="entrez votre mot de passe ici!"
                    v-model="password"
                />
                <label class="form-label" for="form3Example4">Password</label>
              </div>
              <div data-mdb-input-init class="form-outline mb-4">
                <input 
                    type="password" 
                    id="form3Example5" 
                    class="form-control" 
                    placeholder=" confirmez votre mot de passe ici!"
                    v-model="passwordConfirm"
                />
                <label class="form-label" for="form3Example5">Confirm Password</label>
              </div>

              <!-- Checkbox -->
              <div class="form-check d-flex justify-content-center mb-4">
                <input 
                    class="form-check-input me-2" 
                    type="checkbox" 
                    value="" 
                    id="form2Example33" 
                    checked 
                    v-model="subscribe"
                />
                <label class="form-check-label" for="form2Example33">
                  S'inscrire à la newsletter
                </label>
              </div>

              <!-- Submit button -->
              <button type="submit" style="color: black; background-color: white; " data-mdb-button-init data-mdb-ripple-init class="btn btn-success btn-block mb-4">
                S'inscrire
              </button>

              <!-- Register buttons -->
              <div class="text-center">
                <p>Vous avez deja un compte ?</p>
                <button  type="submit" @click="registerUser" data-mdb-button-init data-mdb-ripple-init class="btn btn-link btn-floating mx-1">
                  <i class="fab fa-facebook-f"></i>
                </button>
                <RouterLink to="/" class="btn btn-link btn-floating mx-1" style="color: red;" data-mdb-button-init data-mdb-ripple-init>
                  <i class="fab fa-google">Se connecter</i>
                </RouterLink>

              </div>
            </form>
          </div>
        </div>
      </div>


    </div>
  </div>
  <!-- Jumbotron -->
</section>
<!-- Section: Design Block -->
<!-- Section: Design Block -->
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';
import { useRouter, RouterLink } from 'vue-router';

const router = useRouter();

const name = ref('');
const email = ref('');
const password = ref('');
const passwordConfirm = ref('');
const subscribe = ref(false);
const error = ref(null);

async function registerUser() {
  try {
    const response = await axios.post('/api/register', {
      name: name.value,
      email: email.value,
      password: password.value,
      password_confirmation: passwordConfirm.value,
    });
    localStorage.setItem('token', response.data.token);
    router.push('/dashboard');
  } catch (err) {
    console.log(err);
    error.value = err.response.data.message || 'An error occurred';
  }
}



</script>


  <style scoped>
    .cascading-right {
      margin-right: -50px;
    }
    .align-items-center
    {
        border-radius: 50px;
        margin-left: 25%;
        opacity: 0.8;
    }
    .card, .cascading-right, .bg-body-tertiary {
        color: white;
        background: linear-gradient(to right, #248cee, #2d39df, #113bc7, #0400fc);
      background-color: rgba(255, 255, 255, 0.55) !important;
      backdrop-filter: blur(30px);
    }
    section {
      background: url('../assets/pl.gif') no-repeat center center;
      background-size: cover;
      backdrop-filter: blur(30px);
    }
    @media (max-width: 991.98px) {
      .cascading-right {
        margin-right: 0;
        height: 100%;
        margin-top: 60%;
      }
      section{
        height: 100%;
      }
    }

    @media (min-width: 768px) {
    .cascading-right {
    height: 768xp !important;
    }
    }
    @media (min-width: 769px) {
    .cascading-right {
    border-top-right-radius: .3rem;
    border-bottom-right-radius: .3rem;
    }
    }
</style>