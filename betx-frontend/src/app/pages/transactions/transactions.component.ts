// src/app/pages/transactions/transactions.component.ts

import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { TransactionListComponent } from '../../components/transaction/transaction-list/transaction-list.component';

@Component({
  selector: 'app-transactions',
  standalone: true,
  imports: [CommonModule, TransactionListComponent], // Importe la liste
  template: `
    <div class="app-container">
      <h2>Historique Complet des Transactions</h2>
      <app-transaction-list [showAll]="true"></app-transaction-list>
    </div>
  `,
  styleUrls: ['./transactions.component.css']
})
export class TransactionsComponent {
  // Ce composant est un simple conteneur pour la liste
}