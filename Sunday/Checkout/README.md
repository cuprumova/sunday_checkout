The module code is responsible for adding comments field to the checkout and save this field in the order.
The following frontend and backend changes were implemented:
* the field itself is added via Magento Core Checkout LayoutProcessor and is an extension attribute
* the comments value is saved temporarily in the payment object and then read in the PaymentInformationManagement plugin
* the saving in the order is done with the help of the observer for the quote submitting (as standard fieldset convert was not enough for that)
* displaying of the comment field in the backend has been implemented via layout/template for the adminhtml area
