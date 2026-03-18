<template>
  <ion-page>
    <AppHeader />
    <ion-content class="ion-padding">
      <h2>El meu Perfil</h2>
      <p>Benvingut! Aquí pots pujar els teus nous arxius multimèdia.</p>

      <ion-item class="ion-margin-bottom">
        <ion-label position="stacked">Títol de l'arxiu</ion-label>
        <ion-input v-model="videoTitle" placeholder="Ex: Vacances a la platja"></ion-input>
      </ion-item>

      <file-pond
        name="file"
        ref="pond"
        label-idle="Arrossega el teu vídeo/foto aquí o <span class='filepond--label-action'>Clica per buscar</span>"
        accepted-file-types="video/mp4, video/quicktime, video/x-msvideo, image/jpeg, image/png, image/webp"
        :server="serverOptions"
        @processfile="handleFileProcessed"
      />

    </ion-content>
    <AppFooter />
  </ion-page>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { IonPage, IonContent, IonItem, IonLabel, IonInput, toastController } from '@ionic/vue';
import AppHeader from '@/components/AppHeader.vue';
import AppFooter from '@/components/AppFooter.vue';

// Importem FilePond i els seus estils
import vueFilePond from 'vue-filepond';
import 'filepond/dist/filepond.min.css';
import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';

// Creem el component FilePond amb el connector de validar tipus (vídeos i fotos)
const FilePond = vueFilePond(FilePondPluginFileValidateType);

// Variable per guardar el títol que escrigui l'usuari
const videoTitle = ref('');

// Configuració per dir-li a FilePond on enviar l'arxiu (al teu Laravel)
const serverOptions = computed(() => {
  return {
    process: {
      url: 'http://127.0.0.1:8000/api/multimedia',
      method: 'POST',
      headers: {
        // Li enviem el token perquè Laravel sàpiga qui som
        Authorization: `Bearer ${localStorage.getItem('token')}`,
        Accept: 'application/json'
      },
      // Afegim el títol del vídeo juntament amb l'arxiu
      ondata: (formData: FormData) => {
        formData.append('title', videoTitle.value || 'Vídeo sense títol');
        return formData;
      }
    }
  };
});

// Funció que s'executa quan l'arxiu s'ha pujat correctament
const handleFileProcessed = async (error: any, file: any) => {
  if (error) {
    console.error('Error pujant arxiu:', error);
    return;
  }
  
  // Mostrem un missatge d'èxit a l'estil App mòbil
  const toast = await toastController.create({
    message: 'Arxiu pujat correctament!',
    duration: 2500,
    color: 'success',
    position: 'top'
  });
  await toast.present();
  
  // Netegem el títol per si en vol pujar un altre
  videoTitle.value = '';
};
</script>

<style scoped>
/* Un petit marge per separar el FilePond */
.filepond--root {
  margin-top: 20px;
}
</style>