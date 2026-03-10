# 📦 WMS: Logistics & Inventory Infrastructure Simulation

<div align="center">

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-14.x-336791?style=for-the-badge&logo=postgresql&logoColor=white)
![Apache](https://img.shields.io/badge/Apache-XAMPP-D22128?style=for-the-badge&logo=apache&logoColor=white)
![Architecture](https://img.shields.io/badge/Architecture-MVC_Inspired-green?style=for-the-badge)

**A high-scale warehouse management simulation designed to optimize storage, tracking, and visibility of cosmetic inventory across a 3-story physical infrastructure.**

</div>

---

## 📖 Overview

**WMS (Warehouse Management System)** is a backend-focused engineering project that simulates a massive logistics center. It manages a coordinate-based storage system for a cosmetics company, ensuring data integrity and efficient retrieval of over 12,000 potential storage locations.

The project focuses on implementing **Relational Database Normalization**, **Automated Data Seeding**, and **Dynamic Search Algorithms** using PHP and PostgreSQL to handle real-world inventory scenarios.

## 🏗️ Warehouse Architecture & Design

<img width="975" height="631" alt="wms-project" src="https://github.com/user-attachments/assets/5d30134c-d32b-45da-9fb4-9c11e1c0ee61" />

The infrastructure is modeled as a 3D coordinate system. Each storage slot is uniquely identified by a 5-tier hierarchical address: **Floor > Aisle > Column > Level > Position**.



### 🗺️ Addressing Scheme (Physical Logic)
The warehouse utilizes a structured naming convention for precise industrial picking:

| Segment | Range | Description | Example |
| :--- | :--- | :--- | :--- |
| **Floor** | `1 - 3` | Vertical building levels | `2` |
| **Aisle** | `A - H` | Main corridors per floor | `B` |
| **Column** | `1 - 10` | Shelving units along aisles | `002` |
| **Level** | `1 - 5` | Vertical shelf height (N) | `N3` |
| **Position** | `1 - 10` | Specific slot in the shelf | `-8` |

**Full Coordinate Format:** `2B002N3-8`

## ⚙️ Key Implementations

### 1. Database Engineering (PostgreSQL)
* **Normalization:** Information is decoupled into three relational tables: `ubicaciones` (Physical Map), `productos` (Catalog), and `inventario` (Active Stock).
* **Integrity Constraints:** Use of `FOREIGN KEY` references and `UNIQUE` constraints to prevent data corruption and duplicate catalog entries.
* **Optimization:** Implementation of **LEFT JOIN** queries to visualize the entire infrastructure, including empty storage gaps (vacancies).

### 2. Backend Automation (PHP)
* **Automated Seeding:** High-performance scripts using 5-level nested loops to generate the 12,000 location records in milliseconds.
* **Randomized Inventory:** Utilizes `shuffle()` and `array_slice()` algorithms to simulate a real-world warehouse occupancy without overlapping slots.
* **Batch Processing:** Implemented **SQL Transactions** (`beginTransaction` / `commit`) to ensure atomic bulk data insertion.

### 3. Dynamic UI & Security
* **Search Engine:** A real-time filter system using **SQL ILIKE** and **Wildcards (`%`)** for flexible product lookups.
* **Security:** 100% protected against **SQL Injection** through the use of **PDO Prepared Statements**.
* **Visual Alerts:** UI badges that dynamically change color (Red/Green) based on inventory stock thresholds.



## 📊 System Logic Analysis

### Data Retrieval Flow
The system executes complex relational joins to bridge the physical world with the logical stock:
1.  **Request:** User filters by "Floor 2" and "Aisle B".
2.  **SQL Execution:** A `LEFT JOIN` fetches all coordinates, then filters using `WHERE u.piso = 2 AND u.pasillo = 'B'`.
3.  **Rendering:** PHP iterates the results, applying `str_pad()` formatting to ensure industrial-standard coordinate strings.

### Vacancy Management
By identifying `NULL` values in the `product_id` field via `LEFT JOIN`, the system can instantly report "Available for Loading" spaces, a critical metric for warehouse optimization.

## 🚀 How to Run

To explore the WMS environment:

1.  **Prerequisites:**
    - Install **XAMPP** and enable the `pdo_pgsql` extension in `php.ini`.
    - Ensure **PostgreSQL 14+** is running.
2.  **Database Setup:**
    - Create a database named `bodega_wms_test`.
    - Import the provided `database.sql` file using pgAdmin or psql.
3.  **Clone the repo:**
    ```bash
    git clone [https://github.com/yourusername/WMS-Logistics.git](https://github.com/yourusername/WMS-Logistics.git)
    ```
4.  **Configuration:** Update the connection parameters in `index.php` (host, user, password).

5.  **Run:** Access `http://localhost/WMS-Logistics/index.php` in your browser.
