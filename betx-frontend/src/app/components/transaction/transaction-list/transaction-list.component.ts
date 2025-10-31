// src/app/components/transaction/transaction-list/transaction-list.component.ts

import { Component, OnInit, Input, inject } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterLink } from '@angular/router';
import { TransactionService } from '../../../services/transaction.service';

@Component({
  selector: 'app-transaction-list',
  standalone: true,
  imports: [CommonModule, RouterLink], // Importe CommonModule pour *ngIf, *ngFor
  templateUrl: './transaction-list.component.html',
  styleUrls: ['./transaction-list.component.css']
})
export class TransactionListComponent implements OnInit {
  
  // Limite optionnelle pour l'affichage (utilisé sur le dashboard)
  @Input() limit: number | null = null;
  // Afficher toutes les transactions si ce flag est true (utilisé sur la page dédiée)
  @Input() showAll: boolean = false; 

  private transactionService = inject(TransactionService);

  transactions: any[] = [];
  loading: boolean = true;
  errorMessage: string | null = null;

  ngOnInit(): void {
    this.loadTransactions();
  }

  loadTransactions(): void {
    this.loading = true;
    this.transactionService.getTransactionsHistory().subscribe({
      next: (data) => {
        // Appliquer la limite si elle est définie et que nous ne voulons pas tout afficher
        if (this.limit && !this.showAll) {
          this.transactions = data.slice(0, this.limit);
        } else {
          this.transactions = data;
        }
        this.loading = false;
      },
      error: (err) => {
        this.loading = false;
        this.errorMessage = "Impossible de charger l'historique des transactions.";
        console.error(err);
      }
    });
  }
}