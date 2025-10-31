
import { Injectable, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

const API_URL = '/api/admin'; // Endpoint spécifique à l'admin

@Injectable({
  providedIn: 'root'
})
export class AdminService {

  private http = inject(HttpClient);

  /**
   * Récupère toutes les transactions en attente.
   */
  getPendingTransactions(): Observable<any[]> {
    return this.http.get<any[]>(`${API_URL}/transactions/pending`);
  }

  /**
   * Approuve une transaction (dépôt ou retrait).
   */
  approveTransaction(transactionId: number): Observable<any> {
    return this.http.post(`${API_URL}/transactions/${transactionId}/approve`, {});
  }

  /**
   * Rejette une transaction (dépôt ou retrait).
   */
  rejectTransaction(transactionId: number): Observable<any> {
    return this.http.post(`${API_URL}/transactions/${transactionId}/reject`, {});
  }
}