<template>
  <ion-page>
    <AppHeader />
    
    <ion-content class="ion-padding">
      <h2 class="ion-text-center">Galeria Multimèdia</h2>

      <p v-if="multimediaList.length === 0" class="ion-text-center">
        Encara no hi ha cap arxiu. Fes login i puja'n algun!
      </p>

      <ion-card v-for="item in multimediaList" :key="item.id">
        
        <img v-if="item.file_type.startsWith('image')" :src="getMediaUrl(item.file_path)" alt="Imatge" />
        
        <video v-if="item.file_type.startsWith('video')" controls style="width: 100%;">
          <source :src="getMediaUrl(item.file_path)" :type="item.file_type">
          El teu navegador no suporta vídeos.
        </video>

        <ion-card-header>
          <ion-card-title>{{ item.title }}</ion-card-title>
          <ion-card-subtitle>Pujat el: {{ new Date(item.created_at).toLocaleDateString() }}</ion-card-subtitle>
        </ion-card-header>

        <ion-card-content>
          <ion-button expand="block" :router-link="`/detail/${item.id}`">
            Veure Detalls / Modificar
          </ion-button>
        </ion-card-content>

      </ion-card>
    </ion-content>

    <AppFooter />
  </ion-page>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { IonPage, IonContent, IonCard, IonCardHeader, IonCardTitle, IonCardSubtitle, IonCardContent, IonButton } from '@ionic/vue';
import AppHeader from '@/components/AppHeader.vue';
import AppFooter from '@/components/AppFooter.vue';
import api from '@/api';

// Aquí guardarem la llista d'arxius
const multimediaList = ref<any[]>([]);

// Funció que demana les dades a l'API de Laravel
const fetchMultimedia = async () => {
  try {
    const response = await api.get('/multimedia');
    multimediaList.value = response.data;
  } catch (error) {
    console.error("Error carregant els arxius:", error);
  }
};

// Funció per construir la URL completa de la imatge/vídeo
const getMediaUrl = (path: string) => {
  return `http://127.0.0.1:8000/storage/${path}`;
};

// Aquesta funció s'executa automàticament just quan s'obre la pàgina
onMounted(() => {
  fetchMultimedia();
});
</script>

<style scoped>
ion-card {
  max-width: 500px;
  margin: 20px auto;
}
</style>