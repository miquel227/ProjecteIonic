<template>
  <ion-page>
    <AppHeader />
    <ion-content class="ion-padding">
      
      <div v-if="media" class="detail-container">
        <h2 class="ion-text-center">Detalls de l'arxiu</h2>
        
        <ion-card>
          <img v-if="media.file_type.startsWith('image')" :src="getMediaUrl(media.file_path)" />
          <video v-if="media.file_type.startsWith('video')" controls style="width: 100%;">
            <source :src="getMediaUrl(media.file_path)" :type="media.file_type">
          </video>
          
          <ion-card-content>
            <ion-item>
              <ion-label position="stacked">Modificar Títol</ion-label>
              <ion-input v-model="editTitle"></ion-input>
            </ion-item>
            
            <ion-button expand="block" color="warning" class="ion-margin-top" @click="updateMedia">
              Guardar Nou Títol
            </ion-button>
            
            <ion-button expand="block" color="danger" class="ion-margin-top" @click="deleteMedia">
              Esborrar Arxiu
            </ion-button>
          </ion-card-content>
        </ion-card>
      </div>

      <div v-else class="ion-text-center ion-padding">
        <p>Carregant informació...</p>
      </div>

    </ion-content>
    <AppFooter />
  </ion-page>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { IonPage, IonContent, IonCard, IonCardContent, IonItem, IonLabel, IonInput, IonButton, toastController } from '@ionic/vue';
import AppHeader from '@/components/AppHeader.vue';
import AppFooter from '@/components/AppFooter.vue';
import api from '@/api';

const route = useRoute(); // Per saber quina ID hi ha a la URL
const router = useRouter(); // Per navegar a altres pàgines

const media = ref<any>(null);
const editTitle = ref('');

// URL de la imatge o vídeo
const getMediaUrl = (path: string) => {
  return `http://127.0.0.1:8000/storage/${path}`;
};

// 1. Obtenir les dades d'aquest arxiu (READ)
const fetchDetail = async () => {
  try {
    const response = await api.get(`/multimedia/${route.params.id}`);
    media.value = response.data;
    editTitle.value = media.value.title; // Posem el títol actual a la casella
  } catch (error) {
    console.error("Error al carregar detalls:", error);
  }
};

// 2. Modificar el títol (UPDATE)
const updateMedia = async () => {
  try {
    await api.put(`/multimedia/${route.params.id}`, {
      title: editTitle.value
    });
    
    // Mostrem missatge d'èxit
    const toast = await toastController.create({
      message: 'Títol actualitzat correctament!',
      duration: 2000,
      color: 'success'
    });
    await toast.present();
    
    router.push('/home'); // Tornem a l'inici
  } catch (error) {
    console.error("Error al actualitzar:", error);
  }
};

// 3. Esborrar l'arxiu (DELETE)
const deleteMedia = async () => {
  try {
    await api.delete(`/multimedia/${route.params.id}`);
    
    // Mostrem missatge d'èxit
    const toast = await toastController.create({
      message: 'Arxiu esborrat per sempre.',
      duration: 2000,
      color: 'danger'
    });
    await toast.present();
    
    router.push('/home'); // Tornem a l'inici
  } catch (error) {
    console.error("Error al esborrar:", error);
  }
};

// Quan s'obre la pantalla, carreguem l'arxiu
onMounted(() => {
  fetchDetail();
});
</script>

<style scoped>
.detail-container {
  max-width: 600px;
  margin: 0 auto;
}
</style>