<!DOCTYPE html>
<html>
    <head>
        <title>
            Fox Day Event List
        </title>
    </head>
    <body style="background-color:rgb(255, 242, 226);">
        <a href="index.html">Back to Home</a>
        <div style="margin-top: 75px;
            margin-bottom: 75px;">

        </div>
        <div style="margin-top: 75px;
            margin-bottom: 75px;
            background-color: rgb(255, 255, 255);
            border-radius: 15px;
            padding-bottom: 15px;
            padding-top: 15px;
            margin-left: 600px;
            margin-right: 600px;">
            <h1 style="text-align: center;">Events</h1>
        </div>
        <main style="background-color: rgb(255, 255, 255);
            border-radius: 20px;
            padding-left: 15px;
            padding-right: 15px;
            padding-top: 15px;
            padding-bottom: 15px;
            margin-left: 150px;
            margin-right: 150px;
            font-size: large;
            text-align: center;
            font-size: 25px">
        <?php
        
        $events=array(
            array("Mills Lawn Picnic", "3/1/2026, 12:00 P.M.", "Mills Lawn", "Join us for a picnic on Mills Lawn, food and drinks provided!"),
            array("Park Avenue Urban Hiking", "3/1/2026, 11:00 A.M.", "Mills Lawn Flagpole", "Meet up with a group, and hike aorund to some of the various spots in Winter Park!"),
            array("Student Concert", "3/1/2026, 6:00 P.M.", "Annie Russell Theatre", "Listen to our Music Department showing their talents at the Annie Russell Theatre!"),
            array("Learning to Paint", "3/1/2026 2:00 P.M.", "Cornell Hall for the Social Sciences", "Interested in learning to paint? Join us for a brief introductory class at Cornell Hall!")
        );

        foreach ($events as $event){
            foreach($event as $property){
                echo "| $property ";
            }
            echo "|";
            echo "<br>";
            echo "<br>";
        }
        ?>
        </main>
    </body>
</html>