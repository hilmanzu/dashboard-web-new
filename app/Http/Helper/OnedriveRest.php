<?php

namespace App\Http\Helper;

use Illuminate\Http\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Krizalys\Onedrive\Onedrive;

class OnedriveRest
{
    public $accessToken;
    public $clientId;
    public $clientSecret;
    public $tenantId;
    public $redirectUri;
    public $scope;
    public $state;
    const BASE_URL = 'https://login.microsoftonline.com';
    // const AUTH_URL = 'https://login.microsoftonline.com/common/oauth2/v2.0/authorize';
    // const TOKEN_URL = 'https://login.microsoftonline.com/common/oauth2/v2.0/token';

    public function __construct()
    {
        $this->scope = [
            'files.read',
            'files.read.all',
            'files.readwrite',
            'files.readwrite.all',
            'sites.readWrite.all',
            'offline_access',
        ];

        $this->clientId = env("ONEDRIVE_CLIENT_ID");
        $this->clientSecret = env("ONEDRIVE_CREDENTIAL_SECRET_VALUE");
        $this->redirectUri = env('ONEDRIVE_REDIRECT_URI');
        $this->tenantId = env("ONEDRIVE_TENANT_ID");
    }

    public static function getApplicationToken()
    {
        $values = [
            'client_id'     => env("ONEDRIVE_CLIENT_ID"),
            'client_secret' => env("ONEDRIVE_CREDENTIAL_SECRET_VALUE"),
            'scope'         => 'https://graph.microsoft.com/.default',
            'grant_type'    => 'client_credentials',
        ];

        $headers = [
            'Content-Type' => 'application/x-www-form-urlencoded',
        ];
        $response = Http::asForm()->withHeaders($headers)->post(
            self::BASE_URL . "/" . env("ONEDRIVE_TENANT_ID") . "/oauth2/v2.0/token",
            $values
        )->json();

        return $response;
    }

    public static function getSites()
    {
        $accessToken = self::getApplicationToken()['access_token'];
        $graphUrl = env("ONEDRIVE_GRAPH_URL");
        $endpoint = $graphUrl . "/sites";
        $headers = ['Authorization' => 'Bearer ' . $accessToken];
        $response = Http::withHeaders($headers)->get($endpoint)->json();

        return $response;
    }

    public static function getDriveFromSite($siteId)
    {
        $accessToken = self::getApplicationToken()['access_token'];
        $graphUrl = env("ONEDRIVE_GRAPH_URL");
        $endpoint = $graphUrl . "/sites/" . $siteId . "/drives";
        $headers = ['Authorization' => 'Bearer ' . $accessToken];
        $response = Http::withHeaders($headers)->get($endpoint)->json();

        return $response;
    }

    public static function getItemsFromDrive($driveId)
    {
        $accessToken = self::getApplicationToken()['access_token'];
        $graphUrl = env("ONEDRIVE_GRAPH_URL");
        $endpoint = $graphUrl . "/drives/" . $driveId . "/items/root/children";
        $headers = ['Authorization' => 'Bearer ' . $accessToken];
        $response = Http::withHeaders($headers)->get($endpoint)->json();

        return $response;
    }

    public static function getItemsFromDriveByPath($driveId, $path = null)
    {
        $accessToken = self::getApplicationToken()['access_token'];
        $graphUrl = env("ONEDRIVE_GRAPH_URL");
        $endpoint = ($path == null) ? $graphUrl . "/drives/" . $driveId . "/items/root/children" : $graphUrl . "/drives/" . $driveId . "/root:/" . $path . ":/children";
        $headers = ['Authorization' => 'Bearer ' . $accessToken];
        $response = Http::withHeaders($headers)->get($endpoint)->json();

        return $response;
    }

    public static function getFileFromDrive($driveId, $fileId)
    {
        $accessToken = self::getApplicationToken()['access_token'];
        $graphUrl = env("ONEDRIVE_GRAPH_URL");
        $endpoint = $graphUrl . "/drives/" . $driveId . "/items/" . $fileId;
        $headers = ['Authorization' => 'Bearer ' . $accessToken];
        $response = Http::withHeaders($headers)->get($endpoint)->json();

        return $response;
    }

    public static function getFileContentFromDrive($driveId, $fileId)
    {
        $accessToken = self::getApplicationToken()['access_token'];
        $graphUrl = env("ONEDRIVE_GRAPH_URL");
        $endpoint = $graphUrl . "/drives/" . $driveId . "/items/" . $fileId . "/content";
        $headers = ['Authorization' => 'Bearer ' . $accessToken, 'Accept-Encoding' => 'gzip, deflate'];
        $response = Http::withHeaders($headers)->get($endpoint)->getBody()->getContents();

        return $response;
    }

    public static function downloadFileFromDrive($driveId, $fileId)
    {
        $file = self::getFileFromDrive($driveId, $fileId);

        if (array_key_exists("error", $file)) {
            return $file;
        }

        return response()->streamDownload(function () use ($file) {
            echo self::getFileContentFromDrive($file['parentReference']['driveId'], $file['id']);
        }, $file['name']);
    }

    public static function downloadFileFromDriveToTemp($driveId, $fileId)
    {
        $file = self::getFileFromDrive($driveId, $fileId);

        if (array_key_exists("error", $file)) {
            return $file;
        }
        $fileContent = self::getFileContentFromDrive($file['parentReference']['driveId'], $file['id']);
        $fileId = $file['id'];
        $fileNameExploded = explode('.', $file['name']);
        $fileExtension = end($fileNameExploded);
        $tempFile = tempnam(sys_get_temp_dir(), '');
        rename($tempFile, $tempFile .= $fileId . '.' . $fileExtension);
        file_put_contents($tempFile, $fileContent);

        // dont ask me with this madness, for some reason, you have to cast the file into UploadedFile and store it, or else the file cannot be readable
        $tempFileObject = new File($tempFile);

        $file = new UploadedFile(
            $tempFileObject->getPathname(),
            $tempFileObject->getFilename(),
            $tempFileObject->getMimeType(),
            0,
            true // Mark it as test, since the file isn't from real HTTP POST.
        );

        $file = $file->store('temp');

        return $file;
    }

    public function getLoginUrl()
    {
        $values = [
            'client_id'     => $this->clientId,
            'redirect_uri'  => $this->redirectUri,
            'response_type' => 'code',
            'scope'         => implode(' ', $this->scope),
        ];

        $query = http_build_query($values, '', '&', PHP_QUERY_RFC3986);
        $authorizeUrl = self::BASE_URL . "/" . $this->tenantId . "/oauth2/v2.0/authorize" . "?$query";
        return $authorizeUrl;
    }

    public function getTokensByAuthCode($authCode)
    {
        $values = [
            'client_id'     => $this->clientId,
            'redirect_uri'  => $this->redirectUri,
            'client_secret' => (string) $this->clientSecret,
            'code'          => (string) $authCode,
            'grant_type'    => 'authorization_code',
        ];

        $tokenUrl = self::BASE_URL . "/" . $this->tenantId . "/oauth2/v2.0/token";


        $headers = [];
        $response = Http::asForm()->withHeaders($headers)->post(
            $tokenUrl,
            $values
        )->json();

        return $response;
    }

    public function getTokensByRefreshToken($refreshToken)
    {
        $values = [
            'client_id'     => $this->clientId,
            'redirect_uri'  => $this->redirectUri,
            'client_secret' => (string) $this->clientSecret,
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
        ];

        // dd($values);

        $tokenUrl = self::BASE_URL . "/" . $this->tenantId . "/oauth2/v2.0/token";


        $headers = [];
        $response = Http::asForm()->withHeaders($headers)->post(
            $tokenUrl,
            $values
        )->json();

        if (array_key_exists("error", $response)) {
            if (in_array("700082", $response['error_codes'])) {
                throw new \Exception('relogin');
            } else {
                throw new \Exception($response['error_description'] ?? "Something went wrong.");
            }
        }

        return $response;
    }

    public function uploadSimulationTemplate($accessToken, $templatePath)
    {
        $graphUrl = env("ONEDRIVE_GRAPH_URL");
        // dd(date('Y-m-d H:i:s'))
        // $customFileName = 'inventory-simulation-'.date('Y-m-d H:i:s').'.xlsx';
        $customFileName = 'inventory-simulation-' . time() . '.xlsx';
        $uploadPath = "/me/drive/items/root:/" . $customFileName . ":/content";
        // dd($uploadPath);
        $endpoint = $graphUrl . $uploadPath;

        $templatePath = public_path('/template/available_template/' . $templatePath); //-- perlu ingat $filepath itu di folder template
        $fileTemplateBinary = file_get_contents($templatePath);

        //do the request
        $headers = ['Authorization' => 'Bearer ' . $accessToken];
        $response = Http::send('PUT', $endpoint, [
            'headers' => $headers + ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
            'body' => fopen($templatePath, 'r')
        ])->json();

        return $response;
    }

    public function getShareLink($accessToken, $driveItemId)
    {
        //hardcode my own personal accesstoken
        // $accessToken = "EwB4A8l6BAAUkj1NuJYtTVha+Mogk+HEiPbQo04AAVYN3bgrW/EGaVRdz5t7qXzO65ZP7MqpMnUaWpUJlVFw4m5EuK44lYzVb15LKhggbw8WDYWw4YDSFJyBaxNVKdEQgGcBSM3fBnMFLbIfAw3Jnrp48N7hB2gA8zgvCFrBwUWVxyN2VZEnFPbpuHF/5FIfmCOJf5cA0uH4pV9bmRDQWkvI0IUMEfg+hF//8y6zrDC/Bg9l0YWOIe9JAekveZy/iBL0Q+wwFQVUUB5FHRSAmFmiUGAox2C9j6baD1nDm7eLrIe5KqKISnDfGt+bbMtPxoVJiNBp98HXkkAmz6jPwsvbfdPjQ1tYoYnRH93T85NIz9hHl/ro4qa7lhIbtykDZgAACKaHeLMPZrFvSAJYuYZ1L4U+2G+3nP6D+SbJrG4rjN99RcjOe6np6Ry+z9mNVF6h7h2Igq/32hJd+O3yxe0K5lZLAuOe4w2NX7D3yBs20xQcLj0UtK+JR0KjCLe/4MLZGMFKE0AWFPOMvJ5PxkPpmU/IWDR7EsLaNfczxJP8Zd/tGKvzVaUYrPB/7EQNOy57nE17OZ102wi+JvmCvwVfH+unCQ2JjmmDKGHQh3XXXmdEvAi5dkRchqFHc6bb3usV3zdcJA8fiKPP4IQM3CwIAgmlpjV+IIC62a+nqwJytZVi2weDLKs/otYpcDJGRUn5WQ7KTkUETCYhMDRxb/z+jEz+YxWu1xBNKt8RlOvuOkrJqpEfXeORdz1IU1IOn9oiArtfJncsLDgsL/hZ0kL7JYXkEzhZLNQSl6KQi4bT01hdF0EjcJ5cOMyrjtC64jWz3RhDJeR9SQyZiMYMKBPHXYPW8fUYpbpsbBwTjK5J7xkoOm6pdzZepwwdmG8KGppFm3y/lAs1VNttMGaEACb8+ydi4jgk6PEBPhz/nbSNonhck+LxDeI8LZhM3QU3chiw2N7dyKOUUoUa7iKLjThSaEG6AvI98W9GO/NGQlaZsWRQA9KjuA+XjiPG6XvlLQThPibm8yv694N8/G49v/995LJXaE77fuKZ+VdPwxNrii0rrvlyGB4u+i5orl+f2QCaJ6nU9zkOAKWdVzzJAmzF9zNrNZqzcimgz+Ui8ggFzokvv9U1M84/FnoQZaoKAlzAYB88+4VhPhQ8UA/y7bV0f3Y/EogC";

        $graphUrl = env("ONEDRIVE_GRAPH_URL");
        $uploadPath = "/me/drive/items/" . $driveItemId . "/createLink";
        $endpoint = $graphUrl . $uploadPath;

        //do the request
        $headers = ['Authorization' => 'Bearer ' . $accessToken];
        $postData = ['type' => 'edit', 'scope' => 'organization'];
        $response = Http::withHeaders($headers)
            ->withBody(json_encode($postData), 'application/json')
            ->post($endpoint)->json();

        return $response;
    }

    public static function getDriveItems()
    {
        $endpoint = env("ONEDRIVE_GRAPH_URL") . "/sites";
        $response = Http::post($endpoint)->json();

        dd($response);
    }
}
