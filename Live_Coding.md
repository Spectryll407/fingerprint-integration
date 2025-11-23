Live Development Interview
Simple live interview coding task using Laravel and React
Parties:
dyncep LLC
dyncep LLC
November 22, 2025
1 Introduction
Welcome to the live coding interview. Below are your detailed instructions. Have fun!
2 Quick Description
You will create two separate, simple applications.
One backend, REST API application using PHP Laravel and one frontend application with React and TypeScript.
The application uses a third party API in both applications, the Fingerprint Library / API.
Your job is to integrate it simply in both applications, providing the visitor of the website the ability to see the
information for their own fingerprint profile.
Find the best ways to integrate the third party API, Fingerprint, in both applications. The details are below
.
3 API Credentials
Dashboard URL: dashboard.fingerprint.com
E-Mail: dev@dyncep.com
Password: dbt8jQ8oNax0hbJkNu8R29oWTktXf5LJN
4 Stage 1: MariaDB / MySQL Database Setup
The candidate is required to setup a local MySQL or MariaDB server and create an empty database for application data
storage.
5 Stage 2: Laravel Setup
The candidate must create a new, empty Laravel project and configure the required environment variables
appropriately. Default migrations can be removed, as the user model will not be used.
6 Stage 3: API Development
Integrate the Fingerprint PHP SDK, **only** the getEventfunction.
Service
Implement a service called FpjsService.php to encapsulate the Fingerprint SDK logic. This service will be used in a
controller.
Controller
Create a simple controller with a route that accepts the following parameter:
• fpRequestId: string
This parameter will be passed from the frontend, generated using the React Fingerprint SDK.
This route:
• Accepts the fpRequestId.
• Calls the FingerprintJS API via the service class.
• Create’s a new row in the database via a model to log the request and it’s information.
• Returns the received data to the user (IP Address, City, Country and potentially other data).
1
7 Stage 4: Frontend Development
Create a new, simple React application with TypeScript.
The frontend should:
• Contain a single screen.
• Call the backend route created above.
• Use the Fpjs React SDK to generate an fpRequestId.
• Display the data returned from the backend.
The design is not important. Use of AI tools is encouraged for this stage.
8 Final Remarks
• AI support is only allowed in the frontend development part.
• Backend development must be done using official documentation.
9 End Result
A fully functioning website that:
• Calls the backend route using the generated fpRequestId.
• Displays the information returned by the backend.
2