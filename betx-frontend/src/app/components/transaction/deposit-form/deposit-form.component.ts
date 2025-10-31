// src/app/components/transaction/deposit-form/deposit-form.component.ts

import { Component, EventEmitter, Output, inject } from '@angular/core';
import { CommonModule } from '@angular/common'; // Pour *ngIf, *ngFor, etc.
import { FormBuilder, FormGroup, Validators, ReactiveFormsModule } from '@angular/forms';
import { TransactionService } from '../../../services/transaction.service';

@Component({
  selector: 'app-deposit-form',
  standalone: true, // <-- IMPORTANT : Composant Autonome
  imports: [CommonModule, ReactiveFormsModule], // <-- Dépendances importées ici
  templateUrl: './deposit-form.component.html',
  styleUrls: ['./deposit-form.component.css']
})
export class DepositFormComponent {
  @Output() close = new EventEmitter<void>();

  // Injection moderne des services
  private fb = inject(FormBuilder);
  private transactionService = inject(TransactionService);

  depositForm: FormGroup;
  loading: boolean = false;
  successMessage: string | null = null;
  errorMessage: string | null = null;

  constructor() {
    // La logique de formulaire reste la même
    this.depositForm = this.fb.group({
      amount: [null, [Validators.required, Validators.min(100)]],
      target_xbet_id: [null, [Validators.required]],
      deposit_type: ['auto', [Validators.required]]
    });
  }

  onSubmit(): void {
    if (this.depositForm.invalid) {
      return;
    }

    this.loading = true;
    this.errorMessage = null;
    this.successMessage = null;

    this.transactionService.initiateDeposit(this.depositForm.value).subscribe({
      next: (response) => {
        this.loading = false;
        
        if (this.depositForm.value.deposit_type === 'auto' && response.payment_url) {
          // Dépôt Automatique : Redirection vers Fedapay
          window.location.href = response.payment_url;
        } else {
          // Dépôt Manuel : Afficher le message de succès et fermer
          this.successMessage = response.message;
          setTimeout(() => this.close.emit(), 3000); // Fermeture après 3s
        }
      },
      error: (err) => {
        this.loading = false;
        this.errorMessage = err.error.message || "Erreur lors de l'initialisation du dépôt.";
      }
    });
  }
}