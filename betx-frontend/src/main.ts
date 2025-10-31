import { bootstrapApplication } from '@angular/platform-browser';
import { AppComponent } from './app/app.component';
import { provideHttpClient, withInterceptors } from '@angular/common/http';
import { provideRouter } from '@angular/router';
import { routes } from './app/app.routes';
import { AuthInterceptor } from './app/interceptors/auth.interceptor';
import { registerLocaleData } from '@angular/common'; // <-- NOUVEL IMPORT
import localeFr from '@angular/common/locales/fr'; // <-- NOUVEL IMPORT

// Enregistrement de la locale française
registerLocaleData(localeFr); // <-- NOUVELLE LIGNE

bootstrapApplication(AppComponent, {
  providers: [
    provideRouter(routes), 
    provideHttpClient(
      withInterceptors([AuthInterceptor])
    ),
    // provideLocaleId('fr-FR') // Optionnel si vous voulez définir la locale par défaut
  ]
}).catch(err => console.error(err));