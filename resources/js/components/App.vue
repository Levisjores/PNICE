<template>
  <RouterView></RouterView>
</template>

<script>
import Login from './Login.vue';
import Dashboard from './Dashboard.vue';
import Register from './Register.vue';


export default {
  components: {
    Login,
    Dashboard,
    Register,
  },
};

</script>
