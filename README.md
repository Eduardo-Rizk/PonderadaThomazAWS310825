
# App PHP + Amazon RDS (MariaDB/MySQL) no EC2

Aplicação web simples em **PHP** rodando em **Amazon EC2 (Apache)** e conectada a **Amazon RDS (MariaDB/MySQL)**.  
Baseada no tutorial oficial da AWS (LAMP + RDS) com duas páginas:

- `SamplePage.php` – do tutorial (tabela `EMPLOYEES`)
- `Projects.php` – **implementada por mim** para cumprir os passos 2 e 3 (tabela `PROJECTS`, Create + List)

---

## 📹 Vídeo de demonstração (Passo 5 e 6)

Assista à demonstração com os serviços em execução no **Console da AWS**, a explicação do **deploy** e o papel de cada serviço:

➡️ **URL do vídeo:** https://www.loom.com/share/bfed7881afbc4d35a4eeef2d47206177
---

## ✅ O que este repositório entrega (mapeado aos requisitos)

1) (Tutorial AWS) App web integrado a banco de dados ✅  
2) **Nova tabela `PROJECTS`** com ≥4 campos e ≥3 tipos ✅  
   - `ID` (INT UNSIGNED, PK, AUTO_INCREMENT)  
   - `NAME` (VARCHAR(100))  
   - `BUDGET` (DECIMAL(12,2))  
   - `START_DATE` (DATE)  
   - `ACTIVE` (TINYINT(1))  
   - `CREATED_AT` (TIMESTAMP default CURRENT_TIMESTAMP)
3) **Página `Projects.php`** com **Create + List** ✅  
4) Este **README** descreve conteúdo e instruções ✅  
5) **Vídeo** mostrando EC2/RDS e explicando o deploy ✅  
6) **URL do vídeo** acima neste README ✅

--

