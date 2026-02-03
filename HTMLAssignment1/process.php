<!DOCTYPE html>
<html>
    <head>
        <title>
            Registration Confirmation
        </title>
    </head>
    <body style="background-color:rgb(255, 242, 226);">
        <a href="index.html">Back to Home</a>
        <div style="margin-top: 75px;
            margin-bottom: 75px;">

        </div>
        <main style="background-color: rgb(255, 255, 255);
            border-radius: 20px;
            padding-left: 15px;
            padding-right: 15px;
            padding-top: 15px;
            padding-bottom: 15px;
            margin-left: 150px;
            margin-right: 150px;
            font-size: large;">
            <?php

            $sname = htmlspecialchars($_POST['sname']);
            $email = htmlspecialchars($_POST['email']);
            $events = htmlspecialchars($_POST['events']);
            $year = htmlspecialchars($_POST['year']);
            $favorite = htmlspecialchars($_POST['favorite']);
            $suggestion = htmlspecialchars($_POST['suggestion']);



            if ($sname == NULL || $email == NULL || $events == NULL || $year == NULL){
                echo "One or more of the required fields weren't filled out. Please try again.";
            }
            else{
                
                echo "Thank you for registering! Below, you can review the information you submitted.";
                echo "<br>";
                echo "<br>";
                echo "Name: $sname";
                echo "<br>";
                echo "Email: $email";
                echo "<br>";
                echo "Event: $events";
                echo "<br>";
                echo "Year: $year";
                echo "<br>";

                if($favorite != NULL){
                    echo "What you're excited for: $favorite";
                    echo "<br>";
                }

                if($suggestion != NULL){
                    echo "Your suggestion: $suggestion";
                    echo "<br>";
                }

                echo "<br>";
                echo "If there are any questions or information you wish to change, please contact administration. Their information can be found on the Rollins website.";

            }

            ?>
        </main>
    </body>
</html>