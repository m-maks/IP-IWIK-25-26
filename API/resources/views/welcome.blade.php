<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <title>API Documentation – Stacje paliw</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Prosty, wbudowany styl (bez zależności) --}}
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            margin: 0;
            background: #0f172a;
            color: #e5e7eb;
        }
        header {
            padding: 24px 32px;
            background: #020617;
            border-bottom: 1px solid #1e293b;
        }
        header h1 {
            margin: 0 0 8px 0;
            font-size: 24px;
        }
        header p {
            margin: 0;
            color: #9ca3af;
        }
        main {
            padding: 24px 32px 48px 32px;
            max-width: 1200px;
            margin: 0 auto;
        }
        h2 {
            margin-top: 32px;
            font-size: 22px;
            border-bottom: 1px solid #1f2937;
            padding-bottom: 4px;
        }
        h3 {
            margin-top: 24px;
            font-size: 18px;
        }
        h4 {
            margin-top: 16px;
            font-size: 16px;
        }
        .tag {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-right: 4px;
        }
        .tag-get { background: #064e3b; color: #bbf7d0; }
        .tag-post { background: #1d4ed8; color: #bfdbfe; }
        .tag-role {
            background: #374151;
            color: #e5e7eb;
        }
        .endpoint {
            margin-top: 12px;
            padding: 12px 16px;
            background: #020617;
            border-radius: 10px;
            border: 1px solid #1e293b;
        }
        .endpoint-path {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 13px;
            margin-top: 4px;
            color: #e5e7eb;
            word-break: break-all;
        }
        .endpoint-desc {
            margin-top: 8px;
            color: #d1d5db;
            font-size: 14px;
        }
        .endpoint-subtitle {
            margin-top: 8px;
            font-size: 13px;
            color: #9ca3af;
        }
        pre {
            background: #020617;
            border-radius: 8px;
            padding: 8px 10px;
            overflow-x: auto;
            font-size: 13px;
            border: 1px solid #1e293b;
        }
        code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            font-size: 13px;
        }
        th, td {
            border: 1px solid #1f2937;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background: #020617;
        }
        .note {
            margin-top: 8px;
            padding: 8px 10px;
            border-radius: 6px;
            background: #111827;
            font-size: 13px;
            color: #e5e7eb;
        }
        a {
            color: #60a5fa;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        ul {
            margin-top: 6px;
            padding-left: 20px;
            font-size: 14px;
        }
        li {
            margin-top: 2px;
        }
        .section-intro {
            color: #9ca3af;
            font-size: 14px;
            margin-top: 4px;
        }
    </style>
</head>
<body>
<header>
    <h1>API – Sieć stacji paliw</h1>
    <p>Dokumentacja endpointów dla aplikacji: Kasjer, Franczyzobiorca, Franczyzodawca (WPF C#)</p>
</header>

<main>
    <section>
        <h2>Autoryzacja i uwierzytelnianie</h2>
        <p class="section-intro">
            Wszystkie endpointy (poza logowaniem/rejestracją) wymagają nagłówka:
        </p>
        <pre><code>Authorization: Bearer &lt;token&gt;
Accept: application/json</code></pre>

        <h3>Endpointy Auth (z <code>AuthController</code>)</h3>

        <div class="endpoint">
            <span class="tag tag-post">POST</span>
            <span class="tag tag-role">Kasjer (role = 0)</span>
            <div class="endpoint-path">/api/auth/employee/login</div>
            <div class="endpoint-desc">Logowanie kasjera po <code>employee_id</code>, <code>station_id</code> i haśle.</div>
            <div class="endpoint-subtitle">Body (JSON):</div>
            <pre><code>{
  "employee_id": 1,
  "station_id": 1,
  "password": "secret"
}</code></pre>
        </div>

        <div class="endpoint">
            <span class="tag tag-post">POST</span>
            <span class="tag tag-role">Kasjer (role = 0)</span>
            <div class="endpoint-path">/api/auth/employee/register</div>
            <div class="endpoint-desc">Rejestracja nowego kasjera przypisanego do stacji.</div>
            <div class="endpoint-subtitle">Body (JSON):</div>
            <pre><code>{
  "first_name": "Jan",
  "last_name": "Kowalski",
  "email": "jan.kowalski@example.com",
  "password": "secret123",
  "password_confirmation": "secret123",
  "station_id": 1
}</code></pre>
        </div>

        <div class="endpoint">
            <span class="tag tag-post">POST</span>
            <span class="tag tag-role">Franczyzobiorca (role = 1)</span>
            <div class="endpoint-path">/api/auth/franchisee/login</div>
            <div class="endpoint-desc">Logowanie franczyzobiorcy po emailu i haśle.</div>
            <div class="endpoint-subtitle">Body:</div>
            <pre><code>{
  "email": "owner@example.com",
  "password": "secret"
}</code></pre>
        </div>

        <div class="endpoint">
            <span class="tag tag-post">POST</span>
            <span class="tag tag-role">Franczyzobiorca (role = 1)</span>
            <div class="endpoint-path">/api/auth/franchisee/register</div>
            <div class="endpoint-desc">Rejestracja franczyzobiorcy z przypisaniem do jednej lub wielu stacji.</div>
            <div class="endpoint-subtitle">Body:</div>
            <pre><code>{
  "first_name": "Anna",
  "last_name": "Nowak",
  "email": "anna.nowak@example.com",
  "password": "secret123",
  "password_confirmation": "secret123",
  "station_ids": [1, 2]
}</code></pre>
        </div>

        <div class="endpoint">
            <span class="tag tag-post">POST</span>
            <span class="tag tag-role">Franczyzodawca (role = 2)</span>
            <div class="endpoint-path">/api/auth/franchisor/login</div>
            <div class="endpoint-desc">Logowanie franczyzodawcy po emailu i haśle.</div>
        </div>

        <div class="endpoint">
            <span class="tag tag-post">POST</span>
            <span class="tag tag-role">Wszyscy zalogowani</span>
            <div class="endpoint-path">/api/auth/logout</div>
            <div class="endpoint-desc">Wylogowanie – usuwa bieżący token (Sanctum).</div>
        </div>

        <div class="note">
            <strong>Uwaga:</strong> wszystkie loginy zwracają token w odpowiedzi JSON, np.:
            <pre><code>{
  "message": "Logged in successfully.",
  "token": "1|abcd1234...",
  "token_type": "Bearer",
  "user": { ... }
}</code></pre>
            Token należy przekazywać w nagłówku <code>Authorization</code> przy kolejnych requestach.
        </div>
    </section>

    <section>
        <h2>1) Aplikacja Kasjera – <code>CashierSalesController</code></h2>
        <p class="section-intro">
            Endpointy przeznaczone dla kasjera (<code>role = 0</code>). Wszystkie wymagają zalogowania i tokena.
        </p>

        <h3>Produkty na stacji</h3>

        <div class="endpoint">
            <span class="tag tag-get">GET</span>
            <span class="tag tag-role">Kasjer</span>
            <div class="endpoint-path">/api/cashier/stations/{station}/products</div>
            <div class="endpoint-desc">Zwraca wszystkie produkty dostępne na podanej stacji wraz z danymi produktu.</div>
        </div>

        <div class="endpoint">
            <span class="tag tag-get">GET</span>
            <span class="tag tag-role">Kasjer</span>
            <div class="endpoint-path">/api/cashier/stations/{station}/gas-products</div>
            <div class="endpoint-desc">Zwraca tylko produkty paliwowe: PB95, PB98, ON, LPG, jeśli są dostępne na stacji.</div>
        </div>

        <div class="endpoint">
            <span class="tag tag-get">GET</span>
            <span class="tag tag-role">Kasjer</span>
            <div class="endpoint-path">/api/cashier/stations/{station}/product-by-ean?ean=1234567890123</div>
            <div class="endpoint-desc">Zwraca produkt dostępny na stacji na podstawie kodu EAN.</div>
        </div>

        <h3>Dane do faktury</h3>

        <div class="endpoint">
            <span class="tag tag-get">GET</span>
            <span class="tag tag-role">Kasjer</span>
            <div class="endpoint-path">/api/cashier/invoice-company?tax_id=1234567890</div>
            <div class="endpoint-desc">Zwraca dane firmy do faktury na podstawie NIP (<code>tax_id</code>).</div>
        </div>

        <div class="endpoint">
            <span class="tag tag-post">POST</span>
            <span class="tag tag-role">Kasjer</span>
            <div class="endpoint-path">/api/cashier/invoice-company</div>
            <div class="endpoint-desc">
                Tworzy nową firmę do faktury w systemie na podstawie NIP, nazwy i adresu.
                Zwraca utworzony rekord <code>InvoiceCompany</code>.
            </div>
            <div class="endpoint-subtitle">Body (JSON):</div>
            <pre><code>{
  "tax_id": "1234567890",
  "name": "Firma Sp. z o.o.",
  "address": {
    "street": "ul. Przykładowa 1",
    "city": "Warszawa",
    "postal_code": "00-001",
    "country": "PL"
  }
}</code></pre>
        </div>


        <h3>Sprzedaż (paragon)</h3>

        <div class="endpoint">
            <span class="tag tag-post">POST</span>
            <span class="tag tag-role">Kasjer</span>
            <div class="endpoint-path">/api/cashier/sales</div>
            <div class="endpoint-desc">
                Tworzy sprzedaż – paragon – na podstawie listy produktów i ilości.
                Sprawdza stan magazynowy i aktualizuje <code>stock_quantity</code>.
            </div>
            <div class="endpoint-subtitle">Body:</div>
            <pre><code>{
  "station_id": 1,
  "payment_type": "cash",
  "company_id": 1,               // opcjonalnie, jeśli faktura
  "items": [
    { "product_id": 10, "quantity": 2 },
    { "product_id": 11, "quantity": 40 }
  ]
}</code></pre>
        </div>
    </section>

    <section>
        <h2>2) Aplikacja Franczyzobiorcy – <code>FranchiseeController</code></h2>
        <p class="section-intro">
            Endpointy dla franczyzobiorcy (<code>role = 1</code>). Weryfikują, czy dana stacja należy do zalogowanego użytkownika.
        </p>

        <h3>Paragony i podsumowania</h3>

        <div class="endpoint">
            <span class="tag tag-get">GET</span>
            <span class="tag tag-role">Franczyzobiorca</span>
            <div class="endpoint-path">/api/franchisee/stations/{station}/receipts-summary?from=YYYY-MM-DD&amp;to=YYYY-MM-DD</div>
            <div class="endpoint-desc">
                Zwraca listę paragonów dla stacji oraz ich łączną kwotę w zadanym przedziale czasu.
            </div>
        </div>

        <h3>Stan magazynowy</h3>

        <div class="endpoint">
            <span class="tag tag-get">GET</span>
            <span class="tag tag-role">Franczyzobiorca</span>
            <div class="endpoint-path">/api/franchisee/stations/{station}/inventory</div>
            <div class="endpoint-desc">
                Zwraca aktualny stan magazynowy produktów na stacji (z danymi produktu).
            </div>
        </div>

        <h3>Zapotrzebowania</h3>

        <div class="endpoint">
            <span class="tag tag-post">POST</span>
            <span class="tag tag-role">Franczyzobiorca</span>
            <div class="endpoint-path">/api/franchisee/requests</div>
            <div class="endpoint-desc">Zgłoszenie zapotrzebowania na produkt dla konkretnej stacji.</div>
            <div class="endpoint-subtitle">Body:</div>
            <pre><code>{
  "station_id": 1,
  "product_id": 10,
  "quantity": 100
}</code></pre>
        </div>

        <div class="endpoint">
            <span class="tag tag-get">GET</span>
            <span class="tag tag-role">Franczyzobiorca</span>
            <div class="endpoint-path">/api/franchisee/requests/pending</div>
            <div class="endpoint-desc">Lista oczekujących zapotrzebowań (status = 0) dla stacji danego franczyzobiorcy.</div>
        </div>

        <div class="endpoint">
            <span class="tag tag-post">POST</span>
            <span class="tag tag-role">Franczyzobiorca</span>
            <div class="endpoint-path">/api/franchisee/requests/{stationRequest}/confirm</div>
            <div class="endpoint-desc">
                Potwierdza realizację zapotrzebowania, zwiększa stan magazynowy i usuwa rekord zapotrzebowania.
            </div>
        </div>

        <h3>Pracownicy stacji</h3>

        <div class="endpoint">
            <span class="tag tag-post">POST</span>
            <span class="tag tag-role">Franczyzobiorca</span>
            <div class="endpoint-path">/api/franchisee/stations/{station}/attach-employee</div>
            <div class="endpoint-desc">
                Przypisuje istniejącego użytkownika (pracownika, <code>role = 0</code>) do stacji.
            </div>
            <div class="endpoint-subtitle">Body:</div>
            <pre><code>{
  "email": "kasjer@example.com"
}</code></pre>
        </div>
    </section>

    <section>
        <h2>3) Aplikacja Franczyzodawcy – <code>FranchisorController</code></h2>
        <p class="section-intro">
            Endpointy dla franczyzodawcy (<code>role = 2</code>) – zarządzanie siecią stacji i zapotrzebowaniami.
        </p>

        <h3>Zapotrzebowania</h3>

        <div class="endpoint">
            <span class="tag tag-get">GET</span>
            <span class="tag tag-role">Franczyzodawca</span>
            <div class="endpoint-path">/api/franchisor/requests?status=0|1</div>
            <div class="endpoint-desc">
                Zwraca listę zapotrzebowań. Można opcjonalnie filtrować po statusie:
                <ul>
                    <li><code>0</code> – oczekujące</li>
                    <li><code>1</code> – rozpatrzone</li>
                </ul>
            </div>
        </div>

        <div class="endpoint">
            <span class="tag tag-post">POST</span>
            <span class="tag tag-role">Franczyzodawca</span>
            <div class="endpoint-path">/api/franchisor/requests/{productRequest}/resolve</div>
            <div class="endpoint-desc">
                Rozpatruje zapotrzebowanie – ustawia status, kwotę, przypisuje rozpatrującego.
            </div>
            <div class="endpoint-subtitle">Body:</div>
            <pre><code>{
  "approve": true,
  "request_amount": 1234.56,       // opcjonalne
  "set_amount_from_price": true    // jeśli true, kwota liczona z ceny produktu na stacji
}</code></pre>
        </div>

        <h3>Stacje</h3>

        <div class="endpoint">
            <span class="tag tag-post">POST</span>
            <span class="tag tag-role">Franczyzodawca</span>
            <div class="endpoint-path">/api/franchisor/stations</div>
            <div class="endpoint-desc">Tworzy nową stację z adresem trzymanym w kolumnie JSON.</div>
            <div class="endpoint-subtitle">Body:</div>
            <pre><code>{
  "address": {
    "street": "ul. Przykładowa 1",
    "city": "Warszawa",
    "postal_code": "00-001",
    "country": "PL"
  }
}</code></pre>
        </div>

        <div class="endpoint">
            <span class="tag tag-post">POST</span>
            <span class="tag tag-role">Franczyzodawca</span>
            <div class="endpoint-path">/api/franchisor/stations/{station}/attach-franchisee</div>
            <div class="endpoint-desc">Przypisuje franczyzobiorcę (<code>role = 1</code>) do stacji.</div>
            <div class="endpoint-subtitle">Body:</div>
            <pre><code>{
  "franchisee_id": 5
}</code></pre>
        </div>
    </section>

    <section>
        <h2>Uwagi implementacyjne</h2>
        <ul>
            <li>Wszystkie endpointy poza logowaniem/rejestracją wymagają autoryzacji przez Laravel Sanctum.</li>
            <li>Role użytkowników:
                <ul>
                    <li><code>0</code> – Kasjer (employee)</li>
                    <li><code>1</code> – Franczyzobiorca (franchisee)</li>
                    <li><code>2</code> – Franczyzodawca (franchisor)</li>
                </ul>
            </li>
            <li>Wszystkie daty sprzedaży są trzymane w polu <code>sale_date</code> (typ <code>datetime</code>).</li>
            <li>Stany magazynowe są trzymane w <code>station_products.stock_quantity</code>.</li>
        </ul>
    </section>
</main>
</body>
</html>
