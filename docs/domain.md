# Domain glossary

Portuguese terms as they appear in bank documents, the name used in the code, and what they mean here.

| Portuguese | In the code | Meaning in this project |
|---|---|---|
| Balancete | trial balance | Report with every account's debit and credit totals; the grand total must be zero |
| Conciliação bancária | reconciliation | Matching every bank movement to what was expected, and proving the balances agree |
| Lançamento (no extrato) | bank transaction | One movement in a bank statement |
| Lançamento contábil / partida | journal entry / journal line | A balanced set of debits and credits in the ledger |
| Partidas dobradas | double-entry | Every entry has equal debits and credits |
| Plano de contas | chart of accounts | Tree of ledger accounts |
| Razão | ledger | All journal lines, grouped by account |
| Conta a receber / conta a pagar | expected item (receivable / payable) | What the business expects to receive or pay |
| Boleto | boleto | Bank payment slip with a barcode, registered at the bank |
| Beneficiário / pagador | beneficiary / payer | Who issues and who pays a boleto (old names: cedente / sacado) |
| Nosso número | `nosso_numero` | The bank's id of a boleto; the main key in return files |
| Número do documento / seu número | document number / company reference | The company's own id of a boleto |
| Carteira | wallet | Collection type at the bank (simples, vinculada, caucionada, descontada...) |
| Convênio | agreement code | The contract between the company and the bank for one service |
| Remessa / retorno | remittance / return file | File sent to the bank / file the bank sends back |
| Liquidação | settlement | The boleto was paid |
| Baixa | write-off | The boleto left collection, paid or not |
| Abatimento | rebate | Reduction of the amount granted before payment |
| Juros de mora / multa | interest / fine | Charges for late payment |
| Tarifa | fee | Bank or service fee |
| Vencimento / dia útil | due date / business day | A boleto due on a weekend or bank holiday can be paid on the next business day without charges |
| Código COMPE | `bank_code` | 3-digit bank code in the clearing system |
| ISPB | `ispb` | 8-digit id of the institution in the payment system |
| Agência / conta / DV | branch / account / check digit | |
| Pix | Pix | Instant payment system run by the Central Bank |
| Chave Pix | Pix key | Phone, email, CPF/CNPJ or random key that points to an account |
| endToEndId (E2E) | `end_to_end_id` | Unique id of one Pix payment |
| txid | `pix_txid` | Id the receiver puts in a charge; it comes back with the payment |
| Pix Copia e Cola / BR Code | BR Code payload | Text form of a Pix QR code |
| Devolução | Pix refund | Money returned for a Pix |
| MED | MED return | Special return mechanism (Mecanismo Especial de Devolução) for fraud or operational failure |
| Adquirente / MDR | acquirer / MDR | Card company that deposits card sales / its percentage fee |
| Antecipação de recebíveis | receivables prepayment | Getting card sales earlier for a fee (not in scope yet) |
| Fechamento de período | period close | After it, nothing dated inside the period can change |
| CPF / CNPJ | `cpf` / `cnpj` | Tax ids of people / companies; a CNPJ can be alphanumeric since July 2026 |
| Split payment (CBS/IBS) | split payment | Tax reform mechanism that separates taxes at payment time; appears in CNAB 240 V11.0 segments X-06/X-07; out of scope |
| FITID | `fitid` | Transaction id in OFX files; some banks change it on every export |
