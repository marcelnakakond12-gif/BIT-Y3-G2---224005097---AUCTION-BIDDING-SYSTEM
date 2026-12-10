# system Video Demonstration
https://drive.google.com/file/d/16FGCjI5mnEHpDZsIpy2CxOIt8AxtNqwv/view?usp=sharing

# Auction Bidding System

An online auction platform that allows sellers to list items for auction and buyers to place bids in order to compete for those items.

## 1. Project Overview

The Auction Bidding System is a web-based application developed to simplify the process of buying and selling products through online auctions.

The system provides an environment where:
- Sellers can create and manage auctions.
- Buyers can browse available auctions and place bids.
- The system manages bidding activities and determines auction winners.

## 2. Main Features

### Guest
- View the home page.
- Access the registration and login pages.
- Browse publicly available information.

### Buyer
- Register and log in.
- Browse available auctions.
- Place bids on items.
- Update or withdraw bids where permitted.
- View bidding history and auction results.

### Seller
- Register and log in.
- Create new auctions.
- View and manage owned auctions.
- Edit or delete eligible auctions.
- View auction results.

## 3. Technologies Used

- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL
- Architecture: Model-View-Controller (MVC)
- Asynchronous communication: AJAX / Fetch API
- Data format: JSON

## 4. System Requirements

- PHP [version]
- MySQL [version]
- Apache Web Server
- Web browser
- XAMPP or another compatible local server environment

## 5. Project Structure

```text
Auction-Bidding-System/
├── app/
│   ├── controllers/
│   │   ├── auctionApiController.php  # JSON endpoints for search, bids, and item actions
│   │   ├── auctionController.php     # Auction pages, bidding, creation, and results
│   │   ├── authController.php        # Registration, login, and logout
│   │   └── dashboardController.php  # Dashboard data and actions
│   ├── models/
│   │   ├── auction.php               # Auction results and winner operations
│   │   ├── auction_items.php         # Auction item database operations
│   │   ├── bid.php                   # Bid database operations
│   │   └── users.php                 # User database operations
│   ├── services/
│   │   └── validation.php            # Shared server-side form validation
│   ├── supports/
│   │   ├── flash.php                 # Session flash messages
│   │   ├── redirect.php              # Redirect helpers
│   │   └── view.php                  # View rendering helpers
│   └── views/
│       ├── about/                    # About page
│       ├── auctions/                 # Auction listing and item creation pages
│       ├── auth/                     # Login, registration, and logout pages
│       ├── dashboard/                # Role-specific user dashboard
│       ├── layouts/                  # Shared guest/authenticated headers and footer
│       └── wonAuctions/              # Auction results page
├── assets/
│   ├── css/style.css                 # Application styles
│   └── js/                           # Client-side validation, modals, and auction UI/AJAX
├── config/
│   └── database.php                  # MySQL connection configuration
├── database/
│   └── schema.sql                    # Database and table definitions
├── includes/
│   ├── auth.php                      # Authentication and authorization helpers
│   ├── paths.php                     # Application and asset URL helpers
│   └── session.php                   # Session and CSRF token handling
├── public/
│   └── index.php                     # Application entry point
├── routes/
│   └── web.php                       # Page and JSON API route dispatch
└── README.md

## 6. Database Structure

Database name: AuctionBidding_db

        Users
    Purpose: Stores information about all registered users (sellers and buyers).
        Items
    Purpose: Stores information about products or items that sellers put up for auction.
        Bids
    Purpose: Records the bidding activities of buyers on auction items.
        Auctions
    Purpose: Stores the final results of auctions after the bidding period ends.


## 7. Installation and Setup

1. Clone or download the project.
2. Place the project in the web server directory.
3. Start Apache and MySQL.
4. Create the database or import the provided SQL file.
5. Configure the database connection.
6. Open the project through your local server.

## 8. How to Use the System

1. Open the application.
2. Register an account.
3. Log in using your credentials.
4. Access the dashboard according to your role.
5. Browse auctions or create an auction.
6. Place bids or manage your auctions.

## 9. User Roles and Permissions

Seller are allowed only to insert auction items into the system, allowed to edit the item information, and delete the item only when no one is bidding on. he/she is also allowed to see the all auctions available on the platform and see the results for the won items and their winners.
is the one to track if the end date has reached then confirm to win the item.

Buyer is allowed to navigate the platform, see the available auction items, allowed to search item by title name, allowed to bid on item he/she want but placing the amount higher than the previous bid amount, allowed to see results of all items' winners and also supposed to complete payment for collecting the item.


## 10. Testing

### 10.1 Happy Path Testing (Successful Scenarios)

| No. | Test case / Action | Expected result |
| ---: | --- | --- |
| 1 | Register with valid user details and select either the Buyer or Seller role. | The account is created successfully. |
| 2 | Log in using valid credentials. | The user is authenticated and redirected to the dashboard. |
| 3 | Create an auction as a seller with valid item details, a starting price, and an end date. | The auction is created and appears in the auction listings. |
| 4 | Search for an existing auction item as a buyer. | Matching auction items are displayed. |
| 5 | Place a bid as a buyer that is higher than the current highest bid. | The bid is recorded successfully, and the current highest bid is updated. |

### 10.2 Failure Path Testing (Unsuccessful Scenarios)

| No. | Test case / Action | Expected result |
| ---: | --- | --- |
| 1 | Register using an email address that is already registered. | Registration is rejected, and an appropriate error message is displayed. |
| 2 | Log in using an incorrect password. | Login is rejected, and an error message is displayed. |
| 3 | Submit an auction as a seller with required fields missing or an invalid starting price. | Auction creation is rejected, and validation messages are displayed. |
| 4 | Attempt to place a bid as a buyer that is lower than or equal to the current highest bid. | The bid is rejected, and the current highest bid remains unchanged. |
| 5 | Attempt to access a seller-only page or manage another seller's auction as a buyer. | Access is denied, and no unauthorized changes are made. |

## 11. Security

The Auction Bidding System implements security measures to protect user accounts, data, and application operations, including:

SQL Injection Protection: Uses prepared statements to prevent malicious SQL queries.

XSS Protection: Validates and sanitizes user input and escapes output to prevent malicious script execution.

CSRF Protection: Uses CSRF tokens to prevent unauthorized form submissions and requests.

Input Validation: Ensures users register and submit information using only valid credentials and permitted data formats.

Authentication & Authorization: Ensures each user has an independent account and can only access features permitted by their assigned role (Buyer or Seller).

Session Security: Protects authenticated sessions and restricts access to unauthorized users.

## 12. Known Issues and Future Improvements

    => Online Payment 
    => Email and SMS Notifications
    => auction History
    => Item image
    => Advance search and filter
    => Automatic Auction closing

## 13. Author / Contributors

System developed by NAKAKONDA Marcel.   Year 3.    BIT  Group 2   RegNumber: 224005097
                    
