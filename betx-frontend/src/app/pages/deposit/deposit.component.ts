import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { PaymentService } from '../../services/payment.service'; 
import { FormBuilder, FormGroup, FormsModule, ReactiveFormsModule, Validators } from '@angular/forms';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-deposit',
   standalone: true,
  imports: [
    CommonModule,
    FormsModule,
    ReactiveFormsModule,
  ],
  templateUrl: './deposit.component.html',
  styleUrls: ['./deposit.component.css']
})
export class DepositComponent implements OnInit {

  depositForm!: FormGroup;
  isLoading = false;
  paymentMethods = ['mobile_money', 'card']; // Liste des méthodes FedaPay à afficher
  
  // NOTE: Remplacez par le numéro de téléphone réel de l'utilisateur si vous le stockez
  userPhoneNumber: string = '+22961228165'; 

  constructor(
    private fb: FormBuilder,
    private paymentService: PaymentService,
    private router: Router
  ) {}

  ngOnInit(): void {
    this.depositForm = this.fb.group({
      amount: ['', [Validators.required, Validators.min(100)]], // Montant min. 100 XOF
      target_xbet_id: ['', Validators.required],
      method: ['mobile_money', Validators.required],
    });
  }

  onSubmit() {
    if (this.depositForm.invalid) {
      alert('Veuillez remplir tous les champs correctement.');
      return;
    }
    
    this.isLoading = true;
    const formValue = this.depositForm.value;

    // Définition de la route de retour Angular
    // C'est la route à laquelle FedaPay redirigera l'utilisateur après le paiement.
    // Vous devrez créer ce composant pour afficher le statut final.
    const ANGULAR_REDIRECT_ROUTE = '/payment/status'; 

    const data = {
      amount: formValue.amount,
      method: formValue.method,
      target_xbet_id: formValue.target_xbet_id,
      redirect_route: ANGULAR_REDIRECT_ROUTE,
      phone_number: this.userPhoneNumber // Optionnel, mais recommandé pour le mobile
    };

    this.paymentService.initiateDeposit(data).subscribe({
      next: (response) => {
        this.isLoading = false;
        
        if (response.success && response.redirect_url) {
          // 🚀 Redirection vers la page de paiement FedaPay
          window.location.href = response.redirect_url;
        } else {
          alert(response.message || "Une erreur inconnue est survenue.");
        }
      },
      error: (error) => {
        this.isLoading = false;
        console.error('Erreur d\'initialisation FedaPay', error);
        alert(`Échec de l'initialisation du paiement. Erreur : ${error.error?.error || 'Serveur indisponible.'}`);
      }
    });
  }
}