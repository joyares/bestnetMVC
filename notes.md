Admin Panel
- Admin can login
- Admin can create managers
- Admin can create clients
- Admin can create technicians
- Admin can create Vendor
- Admin can create items
- Admin can create Packages
- Admin can create support tickets
- Admin can create bills and invoice
- Admin can create Expenses
- Admin can create Connection Requests

Manager can do everything(CRU) like admin without login credentials change
Technicians can do everything like manager (Only can create) without login credentials change

clients Properties
-uid auto increment
-username unique
-phone1
-phone2
-addresses list
-FUll Name
-NID

managers Properties
-uid auto increment
-username unique
-password
-phone
-FUll Name
-NID
-address
-daily working time
-leaves
-notes

technicians Properties
-uid auto increment
-username unique
-password
-phone
-FUll Name
-NID
-address
-daily working time
-leaves
-notes

Vendors Properties
-uid auto increment
-username unique
-phone1
-phone2
-addresses
-FUll Name
-NID
-invoices
-payment history
-Items list and details
-items Warranty claim list
-notes


items properties
-id auto increment
-name
-model
-Serial
-Vendor
-unit price
-unit name like pc, kg, meter
-Buying Date
-expiry Date
-Warranty Period
-Warranty Claim List
-Using History
-Store info
-status
-responsible person

Stock Properties
-items list by category, lot
-location
-damaged items
-expired items
-QTY


Packages properties
-id
-name
-details
-speed
-offer
-discount
-price with vat

support tickets properties
-id
-category
-create date
-issue details
-Created by
-assigned manager
-assigned technician
-notes
-Status
-open/closed
-closed date
-comments


bills properties
-client
-month name
-billing date
-status
-package 
-items
-Useges
-date
-bill created by
-bill collected by
-payment methods
-total vat


Expenses properties
-id
-expense categoy 
-expense list by date
-created by
-responsible for
-for daily/weekly/monthly/onetime/recurring
-expense date/time
-cost/amount
-note


Connection Requests properties
-id
-phone no
-Address
-status
-request date
-note
-Schedule
-assigned manager
-assigned technician




