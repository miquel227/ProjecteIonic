<template>
  <ion-page>
    <AppHeader />
    <ion-content class="ion-padding">
      <div class="login-container">
        <h1>Iniciar Sessió</h1>
        
        <p v-if="errorMessage" style="color: red; text-align: center;">{{ errorMessage }}</p>

        <ion-item>
          <ion-label position="stacked">Email</ion-label>
          <ion-input v-model="email" type="email" placeholder="correu@exemple.com"></ion-input>
        </ion-item>
        <ion-item>
          <ion-label position="stacked">Contrasenya</ion-label>
          <ion-input v-model="password" type="password" placeholder="********"></ion-input>
        </ion-item>
        
        <ion-button @click="login" expand="block" class="ion-margin-top">Entrar</ion-button>
        <p class="ion-text-center">
          Encara no tens compte? <router-link to="/register">Registra't aquí</router-link>.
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
import api from '@/api'; // Importem el nostre Axios configurat

const router = useRouter();

// Variables reactives per guardar el que escriu l'usuari
const email = ref('');
const password = ref('');
const errorMessage = ref('');

// Funció que es connecta a l'API
const login = async () => {
  errorMessage.value = ''; // Netegem errors antics
  try {
    const response = await api.post('/login', {
      email: email.value,
      password: password.value
    });

    // Si va bé, guardem el token al localStorage del navegador
    localStorage.setItem('token', response.data.access_token);
    
    // I enviem l'usuari a la seva pàgina de perfil
    router.push('/user');

  } catch (error) {
    console.error(error);
    errorMessage.value = "Correu o contrasenya incorrectes.";
  }
};
</script>

<style scoped>
.login-container { max-width: 400px; margin: 0 auto; margin-top: 50px; }
</style>