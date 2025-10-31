// src/app/components/transaction/withdrawal-form/withdrawal-form.component.ts

import { Component, EventEmitter, Output, OnInit, inject } from '@angular/core';
import { CommonModule } from '@angular/common'; // Pour *ngIf, *ngFor, etc.
import { FormBuilder, FormGroup, Validators, ReactiveFormsModule } from '@angular/forms';
import { TransactionService } from '../../../services/transaction.service';
// import { AuthService } from 'src/app/services/auth.service'; // Non utilisé ici pour l'injection, donc retiré

@Component({
  selector: 'app-withdrawal-form',
  standalone: true, // <-- IMPORTANT : Composant Autonome
  imports: [CommonModule, ReactiveFormsModule], // <-- Dépendances importées ici
  templateUrl: './withdrawal-form.component.html',
  styleUrls: ['./withdrawal-form.component.css']
})
export class WithdrawalFormComponent implements OnInit {
  @Output() close = new EventEmitter<void>();

  // Injection moderne des services
  private fb = inject(FormBuilder);
  private transactionService = inject(TransactionService);

  withdrawalForm: FormGroup;
  loading: boolean = false;
  successMessage: string | null = null;
  errorMessage: string | null = null;

  constructor() {
    this.withdrawalForm = this.fb.group({
      amount: [null, [Validators.required, Validators.min(1000)]],
      withdrawal_code: [null, [Validators.required, Validators.minLength(4)]],
    });
  }

  ngOnInit(): void {
    // La logique ngOnInit est vide dans l'approche simplifiée.
  }

  onSubmit(): void {
    if (this.withdrawalForm.invalid) {
      return;
    }

    this.loading = true;
    this.errorMessage = null;
    this.successMessage = null;

    this.transactionService.requestWithdrawal(this.withdrawalForm.value).subscribe({
      next: (response) => {
        this.loading = false;
        this.successMessage = response.message || 'Demande de retrait soumise avec succès !';
        setTimeout(() => this.close.emit(), 3000); // Fermeture après 3s
      },
      error: (err) => {
        this.loading = false;
        this.errorMessage = err.error.message || "Erreur lors de la soumission du retrait.";
      }
    });
  }
}