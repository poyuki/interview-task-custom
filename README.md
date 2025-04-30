## Invoice Structure:

The invoice should contain the following fields:

* **Invoice ID**: Auto-generated during creation.
* **Invoice Status**: Possible states include `draft,` `sending,` and `sent-to-client`.
* **Customer Name**
* **Customer Email**
* **Invoice Product Lines**, each with:
    * **Product Name**
    * **Quantity**: Integer, must be positive.
    * **Unit Price**: Integer, must be positive.
    * **Total Unit Price**: Calculated as Quantity x Unit Price.
* **Total Price**: Sum of all Total Unit Prices.

## Required Endpoints:

1. **View Invoice**: Retrieve invoice data in the format above.
2. **Create Invoice**: Initialize a new invoice.
3. **Send Invoice**: Handle the sending of an invoice.

## Functional Requirements:

### Invoice Criteria:

* An invoice can only be created in `draft` status.
* An invoice can be created with empty product lines.
* An invoice can only be sent if it is in `draft` status.
* An invoice can only be marked as `sent-to-client` if its current status is `sending`.
* To be sent, an invoice must contain product lines with both quantity and unit price as positive integers greater than
  **zero**.

### Invoice Sending Workflow:

* **Send an email notification** to the customer using the `NotificationFacade`.
    * The email's subject and message may be hardcoded or customized as needed.
    * Change the **Invoice Status** to `sending` after sending the notification.

### Delivery:

* Upon successful delivery by the Dummy notification provider:
    * The **Notification Module** triggers a `ResourceDeliveredEvent` via webhook.
    * The **Invoice Module** listens for and captures this event.
    * The **Invoice Status** is updated from `sending` to `sent-to-client`.
    * **Note**: This transition requires that the invoice is currently in the `sending` status.

## Technical Requirements:

* **Preferred Approach**: Domain-Driven Design (DDD) is preferred for this project. If you have experience with DDD,
  please feel free to apply this methodology. However, if you are more comfortable with another approach, you may choose
  an alternative structure.
* **Alternative Submission**: If you have a different, comparable project or task that showcases your skills, you may
  submit that instead of creating this task.
* **Unit Tests**: Core invoice logic should be unit tested. Testing the returned values from endpoints is not required.
* **Documentation**: Candidates are encouraged to document their decisions and reasoning in comments or a README file,
  explaining why specific implementations or structures were chosen.

## Setup Instructions:

* Start the project by running `./start.sh`.
* To access the container environment, use: `docker compose exec app bash`.

## Launch of tests
* docker exec app php bin/phpunit
in case if DB is not initialized
* docker exec app php bin/console --env=test doctrine:database:create
* docker exec app php bin/console --env=test doctrine:schema:create

## To perform end-to-end flow

Using Jetbrains IDE

1. Execute request `./testRequest/invoice/create.http` UUID of created entity will ber returned
2. Execute request `./testRequest/invoice/view.http` using returned on step 1 UUID to validate entity state of entity
   and check status
3. Execute request `./testRequest/invoice/send.http` using returned on step 1 UUID to initiate sending (new log record
   with prefix `notification` can be found in ./var/log/dev.log)
4. Execute request `./testRequest/invoice/view.http` using returned on step 1 UUID to validate entity state of entity
   and check status
5. Execute request `./testRequest/notivfication/hook.http` using returned on step 1 UUID to check entity state
6. Execute request `./testRequest/invoice/view.http` using returned§ on step 1 UUID to validate entity state of entity
   and check status

Using a Postman collection `./testRequests/Interview-task-custom.postman_collection.json`

1. Execute request `Create` UUID of created entity will ber returned
2. Execute request `View` using returned on step 1 UUID to validate entity state of entity
   and check status
3. Execute request `Send` using returned on step 1 UUID to initiate sending (new log record
   with prefix `notification` can be found in ./var/log/dev.log)
4. Execute request `View` using returned on step 1 UUID to validate entity state of entity
   and check status
5. Execute request `Hook` using returned on step 1 UUID to check entity state
6. Execute request `View` using returned§ on step 1 UUID to validate entity state of entity
   and check status

## Implementation details

I have a doubt related to my understanding about usage of **DummyDriver** and a **hook**:

I didn't trigger **hook** anyhow in a **send** flow because in case of any asynchronous interaction with **hook**
functionality, it will cause in status conflict behavior as invoice status should be updated only after sending
notification, so the **hook** functionality suppose to be triggered asynchronously: or some separate flow as a result of
sending notification functionality or using asynchronous message broker registering **hook** endpoint alternative as
message consumer and triggering it in some **DummyDriver** alternative implementation of some
**MessageBrokerDrivenDriver**

Application allows to switch message template building logic using environment variable `TEMPLATE_ENGINE` it supports 2
values `twig` (HTML template engine) and `hardcoded` based on hardcoded php-string-based templates. If the environment
variable is not provided, hardcode used by default