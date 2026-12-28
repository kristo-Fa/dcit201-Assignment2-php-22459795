/* HOW IT WAS RUNNED 
cd q3-polymorphism
php index.php 
cd 

OUTPUT
 CHECKOUT PAYMENT METHODS POLYMORPHISM TEST 
--- PROCESSING CHECKOUT FOR GHS 200.00 ---
Method: Mobile Money (MTN - 0241234567)  | Amount: GHS 200.00 | Fee: GHS  2.00 | Total: GHS 202.00
Method: Card Payment (ending in 4444)    | Amount: GHS 200.00 | Fee: GHS  5.00 | Total: GHS 205.00
Method: Cash Payment                     | Amount: GHS 200.00 | Fee: GHS  0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank)         | Amount: GHS 200.00 | Fee: GHS  3.50 | Total: GHS 203.50
TOTAL FEES COLLECTED: GHS 10.50
--- TESTING INVALID MOBILE MONEY NUMBER (TRY/CATCH) ---
Attempting to create MobileMoney with invalid 5-digit phone (12345)...
Caught Exception: Phone number must be exactly 10 digits starting with 0.
Attempting to create MobileMoney with number not starting with 0 (02412345678)...
Caught Exception: Phone number must be exactly 10 digits starting with 0.

checkout() uses interface polymorphism and dynamic binding. Its parameter is type-hinted as PaymentMethod, so every object passed to it must implement getName() and getFee(float $amount). At runtime, PHP automatically calls the specific implementation belonging to the concrete object, such as MobileMoney, CardPayment, CashPayment, or BankTransfer. No conditional checks using if, switch, or instanceof are needed.

A new GiftVoucher class should be created and should implement the PaymentMethod interface by defining its own getName() and getFee(float $amount) methods.

The checkout() function and existing payment classes do not need to be changed. This demonstrates the Open/Closed Principle: the system is open to extension but closed to modification.

I used ai tools to explain various and help me find solutions to certain statements i  the code
..*/