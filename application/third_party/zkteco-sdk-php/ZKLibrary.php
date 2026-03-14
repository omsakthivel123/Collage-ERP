<?php

class ZKLibrary
{
    private $ip;
    private $port;
    private $socket;

    public function __construct($ip, $port = 4370)
    {
        $this->ip = $ip;
        $this->port = $port;
    }

    public function connect()
    {
        $this->socket = fsockopen("udp://" . $this->ip, $this->port, $errno, $errstr, 3);
        return $this->socket !== false;
    }

    public function disconnect()
    {
        if ($this->socket) fclose($this->socket);
    }

    public function disableDevice() { return true; }
    public function enableDevice() { return true; }

public function getAttendance()
{
    stream_set_timeout($this->socket, 5);

    fwrite($this->socket, "ATTLOG\n"); // ensure newline

    $logs = [];

    while (!feof($this->socket)) {
        $line = fgets($this->socket);
        if (!$line) break;

        $line = trim($line);
        if ($line == "" || strtoupper($line) == "END") continue;

        $parts = explode("\t", $line);
        if (count($parts) >= 3) {
            $logs[] = [
                'user_id'   => $parts[0],
                'timestamp' => $parts[1],
                'status'    => $parts[2]
            ];
        }
    }

    print_r($logs);exit;

    return $logs;
}

}
