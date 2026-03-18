<template>
  <ion-page>
    <AppHeader />
    <ion-content class="ion-padding">
      <div class="login-container">
        <h1>Crear un compte</h1>
        
        <p v-if="errorMessage" style="color: red; text-align: center;">{{ errorMessage }}</p>

        <ion-item>
          <ion-label position="stacked">Nom</ion-label>
          <ion-input v-model="name" type="text" placeholder="El teu nom"></ion-input>
        </ion-item>
        
        <ion-item>
          <ion-label position="stacked">Email</ion-label>
          <ion-input v-model="email" type="email" placeholder="correu@exemple.com"></ion-input>
        </ion-item>
        
        <ion-item>
          <ion-label position="stacked">Contrasenya</ion-label>
          <ion-input v-model="password" type="password" placeholder="Mínim 8 caràcters"></ion-input>
        </ion-item>

        <ion-item>
          <ion-label position="stacked">Confirmar Contrasenya</ion-label>
          <ion-input v-model="password_confirmation" type="password" placeholder="Repeteix la contrasenya"></ion-input>
        </ion-item>
        
        <ion-button @click="register" expand="block" class="ion-margin-top">Registrar-se</ion-button>
        
        <p class="ion-text-center">
          Ja tens compte? <router-link to="/login">Inicia sessió aquí</router-link>.
        </p>
      </div>
    </ion-content>
    <AppFooter />
  </ion-page>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { IonPage, IonContent, IonItem, IonLabel, IonInput, IonButton } from '@ionic/vue';
import AppHeader from '@/components/AppHeader.vue';
import AppFooter from '@/components/AppFooter.vue';
import api from '@/api';

const router = useRouter();

const name = ref('');
const email = ref('');
const password = ref('');
const password_confirmation = ref('');
const errorMessage = ref('');

const register = async () => {
  errorMessage.value = '';
  try {
    const response = await api.post('/register', {
      name: name.value,
      email: email.value,
      password: password.value,
      password_confirmation: password_confirmation.value
    });

    // Guardem el token i anem directament al perfil de l'usuari
    localStorage.setItem('token', response.data.access_token);
    router.push('/user');

  } catch (error: any) {
    console.error(error);
    errorMessage.value = "Error en el registre. Revisa que les dades siguin correctes i la contrasenya tingui 8 caràcters.";
  }
};
</script>

<style scoped>
.login-container { max-width: 400px; margin: 0 auto; margin-top: 50px; }
</style>