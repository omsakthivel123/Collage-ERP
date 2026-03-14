<?php
class ZKLib
{
    protected $ip;
    protected $port;
    protected $socket;

    function __construct($ip, $port = 4370)
    {
        $this->ip = $ip;
        $this->port = $port;
    }

    public function connect()
    {
        $this->socket = @fsockopen($this->ip, $this->port, $errno, $errstr, 3);
        return ($this->socket) ? true : false;
    }

    public function disconnect()
    {
        if ($this->socket) fclose($this->socket);
    }

    public function disableDevice()
    {
    }

    public function enableDevice()
    {
    }

    public function getAttendance()
    {
        if (!$this->socket) return [];
        $attendance = [];
        $command = "\x05";
        fwrite($this->socket, $command);
        $data = fread($this->socket, 8192);
        if (!$data) return [];
        $records = explode("\n", trim($data));
        foreach ($records as $rec) {
            $parts = explode(',', $rec);
            if (count($parts) < 4) continue;
            $attendance[] = [
                intval($parts[0]),
                intval($parts[1]),
                intval($parts[2]),
                $parts[3]
            ];
        }
        return $attendance;
    }
}
