<?php

class userModel
{
    function logincheck($email, $password )

    {
        $userList=[

        ["email"=>"abc@email.com","password"=>"11111111","role"=>"user"], // Quote array keys; an unquoted role is treated as a constant.
        ["email"=>"xyz@email.com","password"=>"22222222","role"=>"user"], // Quote array keys; an unquoted role is treated as a constant.
        ["email"=>"admin@email.com","password"=>"admin123","role"=>"admin"] // Quote array keys; an unquoted role is treated as a constant.
        ];


        for($i=0;$i<count($userList);$i++)
            {
                if ($userList[$i]["email"]==$email && $userList[$i]["password"]==$password)
                {
                    return $userList[$i]["role"];
                }
            }
        


    }
}


?>