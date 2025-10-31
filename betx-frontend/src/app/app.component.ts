import { Component } from '@angular/core';
import { RouterOutlet } from '@angular/router';

@Component({
  selector: 'app-root',
  standalone: true, // <-- Déclaré comme composant autonome
  imports: [RouterOutlet], // <-- Importe les modules/composants/directives utilisés ici
  templateUrl: './app.component.html',
  styleUrls: ['./app.component.css']
})
export class AppComponent {
  title = 'betx-frontend';
}