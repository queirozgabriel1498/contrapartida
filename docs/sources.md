# External sources

Bank file layouts and payment rules come from these documents. They are not committed (they are copyrighted); the SHA-256 identifies the exact file each transcription came from. All were downloaded in December 2026.

| # | Document | Version | Used for | Official URL |
|---|---|---|---|---|
| 1 | FEBRABAN, Layout Padrão Febraban 240 posições | V11.0, 2026-09-11 | CNAB 240 layouts | [febraban.org.br](https://cmsarquivos.febraban.org.br/Arquivos/documentos/PDF/Layout%20padrao%20CNAB240%20V%2011_0%20-%202026_09_11.pdf) |
| 2 | FEBRABAN, same document | V10.11, 2023-08-21 | Files that still declare the older version | [febraban.org.br](https://cmsarquivos.febraban.org.br/Arquivos/documentos/PDF/Layout%20padrao%20CNAB240%20V%2010%2011%20-%2021_08_2023.pdf) |
| 3 | Caixa, Leiaute CNAB 240 Extrato Eletrônico para Conciliação Bancária | 38.185 v005, May 2022 | Caixa statement overlay | [caixa.gov.br](https://www.caixa.gov.br/Downloads/extrato-eletronico-conciliacao-bancaria/Manual_de_Leiaute_CNAB_240_Extrato_Eletronico_Para_Conciliacao_Bancaria.pdf) |
| 5 | Bradesco, Manual de Procedimentos nº 4008.524.0121, Troca de Arquivos – Cobrança | v17, revised 2020-09-28 | Bradesco CNAB 400 return | [banco.bradesco](https://banco.bradesco/assets/pessoajuridica/pdf/4008-524-0121-layout-cobranca-versao-portugues.pdf) |
| 6 | Itaú, Cobrança CNAB 400 | January 2017 | Itaú CNAB 400 return | [itau.com.br](https://download.itau.com.br/bankline/layout_cobranca_400bytes_cnab_itau.pdf) |
| 7 | Banco Central, Manual de Padrões para Iniciação do Pix | v2.10.0 (IN BCB 769, 2026-08-19) | BR Code and QR payloads | [bcb.gov.br](https://www.bcb.gov.br/content/estabilidadefinanceira/pix/Regulamento_Pix/II_ManualdePadroesparaIniciacaodoPix.pdf) |
| 8 | Banco Central, Manual do BR Code | v2.0.1 | EMV QR code rules | [bcb.gov.br](https://www.bcb.gov.br/content/estabilidadefinanceira/spb_docs/ManualBRCode.pdf) |
| 9 | Banco Central, Pix API | release 2.10.0 | Webhook payloads | [github.com/bacen/pix-api](https://github.com/bacen/pix-api/tree/2.10.0) |
| 10 | Receita Federal, Manual de cálculo do DV do CNPJ, and Q&A on the alphanumeric CNPJ | IN RFB 2.229/2024 | CNPJ validation and the `12.ABC.345/01DE-35` test vector | [manual](https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/documentos-tecnicos/cnpj/manual-dv-cnpj.pdf), [Q&A](https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/perguntas-e-respostas/cnpj/cnpj-alfanumerico.pdf) |
| 11 | FDX, OFX specifications | 1.0.2, 2.2 (2017), Banking 2.3 (2020) | OFX reader | [financialdataexchange.org](https://financialdataexchange.org/about-fdx/ofx-work-group/) |

Number 4 (Banco do Brasil segment E) is reserved. It is only needed if a real BB file differs from the FEBRABAN layout.

Bradesco and Banco do Brasil answer HTTP 403 to scripted downloads; download those in a browser.

## SHA-256

```
95a67618027784e9b9b4c4a48c8290082c2bb2245db758619a733f80f36204f4  01-febraban-cnab240-v11.0-2026-09-11.pdf
246c9e261e951d20f9bf5d8a8e339b10009d4257d8cb70a1ae7e165e531788e6  02-febraban-cnab240-v10.11-2023-08-21.pdf
99b0c4b659a7072dbd168ac8f97e3b6d62ffa15ec0759ccf1dd5309e2e669401  03-caixa-cnab240-extrato-conciliacao.pdf
e5a4fc2c365420bf7f6e36f0354c091a368917ed38baebe0447f6dfadc8d7770  05-bradesco-cobranca-cnab400-4008-524-0121-v17.pdf
0e0fd3456e58f18deb29918452771b1c68f52b98afc9dcfd7a8c12d04242c280  06-itau-cobranca-cnab400-2017-01.pdf
fd4422bac3bb3237d26decedc8725c08449aeb7729c243165fbe5832cb236b3d  07-bcb-manual-iniciacao-pix.pdf
0fa74b6addef1f1f088338bfa1a07d56a23eb29107f64192c4bf059800075533  08-bcb-manual-br-code-v2.0.1.pdf
8ad7bcbaff67fcaccc4d08fdaff448bf3d0950e2e1dd48655ff310bb158917dd  09-bacen-pix-api-2.10.0-changelog.md
5c39d711674551c2ce2ced9263724d58237ea84cf9594950a5c479a96e354310  09-bacen-pix-api-2.10.0-openapi.yaml
7bb839f6c9beb968bd5bb67d31dd5db090d2333be55815759cfb293e639b4754  10-rfb-manual-dv-cnpj.pdf
c59ab587536ca22f634373cd6a0603afc834f286d3f557e60ad488f4e6264835  10-rfb-perguntas-respostas-cnpj-alfanumerico.pdf
e8de7cfbdf5d801ccd9ece4b3eeeb7e7620b6a16c16202fff5206ab54608a5f2  11-fdx-ofx-1.0.2-spec.zip
3a654950005810986707b886177692412ac965132a7f04a0724ec7e854e4eb32  11-fdx-ofx-2.2-spec.pdf
7370a08e44da263b6a4297c370b797d60e367a6d8cca6afd7d38f54faf87ead0  11-fdx-ofx-2.3-all-banking-files.zip
f2df0f639ece573c28420cd6015086bebbcd33c6ac42d92e4406a130de0bc198  11-fdx-ofx-banking-specification-v2.3.pdf
```

Adding a document: download it, add its hash here and a row above, and cite its page numbers in whatever you transcribe from it.
