# CNAB layouts

Each file describes one fixed-width file format as data. The `packages/cnab` reader and writer (coming with milestone M6) load these files instead of having one class per bank.

| File | Format | Source |
|---|---|---|
| `cnab240/common.yaml` | CNAB 240 file header and trailer | FEBRABAN V11.0, pages 18-19 |
| `cnab240/statement.yaml` | Statement for bank reconciliation: batch header, segment E, batch trailer | FEBRABAN V11.0, pages 103-107 |
| `cnab240/collection-return.yaml` | Boleto return: batch header, segments T and U, batch trailer | FEBRABAN V11.0, pages 68, 83, 84, 87 |
| `cnab240/banks/104.yaml` | Caixa's three segment E versions, as an overlay on `statement.yaml` | Caixa 38.185 v005, pages 7-10 |
| `cnab400/341-itau-return.yaml` | Itaú boleto return | Itaú "Cobrança CNAB 400", January 2017, pages 13-17 |
| `cnab400/237-bradesco-return.yaml` | Bradesco boleto return | Bradesco manual 4008.524.0121 v17, pages 35-41 |

Every file records the document, pages and SHA-256 it was copied from. The documents themselves are listed in [`../sources.md`](../sources.md).

## Format

```yaml
- { name: amount, start: 151, length: 18, type: amount, decimals: 2, ref: G090 }
```

`start` is 1-based, as in the bank documents. `ref` is the FEBRABAN field code, so a field can be looked up in the document's glossary. Types:

- `numeric`: digits, kept as a string (branch and account numbers keep their leading zeros). Only counts and amounts become numbers.
- `alpha`, `blank` (written as spaces), `zeros` (written as zeros).
- `date_ddmmyyyy`, `date_ddmmyy` (CNAB 400, read as 20yy), `time_hhmmss`. All-zero dates are null.
- `amount` with `decimals`: unsigned, implied decimal point. In the FEBRABAN tables the "Nº Dig" column counts only the integer digits, so "16 digits, 2 decimals" is 18 characters.

A record with `keep_raw: true` is recognized and stored as it is, without mapping its fields.

## How these files were checked

The text of each PDF was extracted, and a script compared every field with its row on the cited page: start, end, size, decimals, numeric or alphanumeric, field code and default value. Every record covers position 1 to the record length with no gaps and no overlaps, and the number of fields matches the number of rows in the PDF table. All files passed with zero differences. The same 200 FEBRABAN fields are also identical in V10.11 (2023).

Bradesco's tables mark the type with an `X` under column A or N instead of a COBOL picture. The type was taken from the horizontal position of that `X`; 79 of 88 fields were checked that way and the other 9 by reading the cell.

## Things the documents get wrong or leave open

- FEBRABAN collection batch header, field 13.1: labeled "Dígito Verificador da Conta" but cites G009 and sits right after the branch code. Read as the branch check digit.
- FEBRABAN collection batch trailer, field 11.5: labeled as a quantity but has 15 + 2 digits and code C071. Read as a total value.
- The company document has 14 characters in statement records (19-32) and 15 in the collection batch header (19-33). Later fields shift by one.
- Caixa chooses the segment E version through the batch layout version: `033` is its version 089, `030` is 040 and `020` is 030. Version 030 leaves the accounting date blank, so the reader falls back to the entry date.
- Itaú prints the rebate picture as `9(11)V((2)`. Its cheque record also uses type `1`; this repository tells it apart by occurrence `69` or `76`, which still needs a sample file to confirm.
- Bradesco's trailer gives the label "Valor dos Registros – Ocorrência 06" to two fields (75-86 and 92-103). Both are read and compared with the sum of the details until a sample file shows which one the bank fills.
- Neither bank manual knows Pix (Itaú 2017, Bradesco revised 2020-09-28). Unknown liquidation or origin codes are kept and flagged.

## Occurrence codes

CNAB 240 uses FEBRABAN's table C044. CNAB 400 banks have their own codes:

| Event | Itaú (341) | Bradesco (237) |
|---|---|---|
| Settlement | `06`, `07` (partial), `08` (at the notary) | `06`, `15` (at the notary), `17` (after write-off) |
| Settlement reversal, review only | | `22`, `40` |
| Write-off, review only | `09`, `10`, `32`, `47`, `59`, `72` | `09`, `10` |
| Fee | `20`, `23`, `26`-`30`, `33`-`46`, `48`, `51`-`56`, `61`, `62`, `80`, `82` | `28` (and the registration fee on `02`) |
| Registration | `02`, `03`, `60`, `64`, `71`, `73` | `02`, `03`, `24` |
| Cheque, review only | `65`, `69`, `76` | `16` |

Any other listed code is stored and ignored by the matching engine. A code missing from the manual goes to review.
