<template>
  <ion-header>
    <ion-toolbar color="primary">
      <ion-title>IonicVideosApp</ion-title>
      <ion-buttons slot="end">
        <ion-button router-link="/home">Inici</ion-button>
        
        <ion-button v-if="!isLoggedIn" router-link="/login">Login</ion-button>
        
        <ion-button v-if="isLoggedIn" router-link="/user">Perfil</ion-button>
        <ion-button v-if="isLoggedIn" @click="logout">Sortir</ion-button>
      </ion-buttons>
    </ion-toolbar>
  </ion-header>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { IonHeader, IonToolbar, IonTitle, IonButtons, IonButton } from '@ionic/vue';
import api from '@/api';

const router = useRouter();

// Comprovem si hi ha un token guardat per saber si estem a dins
const isLoggedIn = ref(!!localStorage.getItem('token'));

// Funció per tancar sessió
const logout = async () => {
  try {
    await api.post('/logout'); // Avisem al Laravel que tanquem sessió
  } catch (error) {
    console.error(error);
  } finally {
    localStorage.removeItem('token'); // Esborrem la "clau" del navegador
    isLoggedIn.value = false;
    router.push('/home'); // L'enviem a la pàgina principal
    setTimeout(() => location.reload(), 100); // Recarreguem ràpidament per netejar la memòria
  }
};
</script>