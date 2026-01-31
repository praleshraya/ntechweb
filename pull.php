<?php 

$output = shell_exec('eval "$(ssh-agent -s)"');
$output = shell_exec('ssh-add ~/.ssh/known_hosts ~/.ssh/ntech && ntech1');
$output = shell_exec('git clone git@github.com:wbtnp/ntech.git');

echo $output;
?>1