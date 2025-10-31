// src/app/services/transaction.service.ts

import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

const API_URL = '/api/transactions';

@Injectable({
  providedIn: 'root'
})
export class TransactionService {

  constructor(private http: HttpClient) { }

  /**
   * Initialise un dépôt (Auto ou Manuel)
   * @param data { amount, target_xbet_id, deposit_type }
   */
  initiateDeposit(data: any): Observable<any> {
    return this.http.post(`${API_URL}/deposit/initiate`, data);
  }

  /**
   * Soumet une demande de retrait
   * @param data { amount, withdrawal_code }
   */
  requestWithdrawal(data: any): Observable<any> {
    return this.http.post(`${API_URL}/withdrawal/request`, data);
  }

  /**
   * Récupère l'historique des transactions de l'utilisateur
   */
  getTransactionsHistory(): Observable<any[]> {
    return this.http.get<any[]>(`${API_URL}`);
  }

  // --- Logique d'Admin (Optionnel, à protéger par un AdminGuard plus tard) ---

  getPendingTransactions(): Observable<any[]> {
    return this.http.get<any[]>(`${API_URL}/admin/pending-transactions`);
  }
}