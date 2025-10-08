<?php

class Asana extends Controller
{
    /**
     * Your Domain URL, Personal Access Token and Workspace GID.
     * Replace these with your actual values.
     */
    private $yourDomain = 'https://example.com';
    private $token     = '';
    private $workspace = '';

    public function __construct()
    {
        // If you need to load helpers, libraries, or config items, do it here.
    }

    /**
     * Helper method to perform a POST request to the Asana API.
     *
     * @param string $url   The full Asana endpoint URL.
     * @param array  $data  The payload to send under "data".
     *
     * @return array  Decoded 'data' portion of Asana's JSON response.
     * @throws \Exception If the HTTP status code is not 2xx.
     */

    public function index()
    {
        $categoryName = @$_REQUEST['category'];
        $keywordName = @$_REQUEST['keyword'];
        $projectName = "$categoryName - Keyword: $keywordName";
        $append = " - $projectName";
        try {
            // 1) Create a new project
            $projectPayload = [
                'name'      => $projectName,
                'workspace' => $this->workspace,
            ];
            $project = $this->asanaPost(
                'https://app.asana.com/api/1.0/projects',
                $projectPayload
            );
            //echo "Created Project GID={$project['gid']}\n";

            // 2) Define sections and their tasks
            $sections = [
                'SEO'      => ['Related Keywords'.$append, 'Topic'.$append, 'Meta Details'.$append],
                'Creative' => ['Meta Image'.$append, 'Top Image'.$append],
                'Content'  => ['Content'.$append, 'Review Content'.$append],
                'Social'   => ['Facebook'.$append],
            ];

            // 3) Create each section under the newly created project
            $sectionGids = [];
            foreach ($sections as $sectionName => $taskList) {
                $sectionPayload = [
                    'name'    => $sectionName,
                    'project' => $project['gid'],
                ];
                $sectionData = $this->asanaPost(
                    'https://app.asana.com/api/1.0/sections',
                    $sectionPayload
                );
                $sectionGids[$sectionName] = $sectionData['gid'];
            }

            // 4) For each section, create its tasks and assign them
            foreach ($sections as $sectionName => $taskList) {
                foreach ($taskList as $taskName) {
                    // Base payload for every task
                    $taskPayload = [
                        'name'        => $taskName,
                        'workspace'   => $this->workspace,
                        'projects'    => [$project['gid']],
                        'memberships' => [
                            [
                                'project' => $project['gid'],
                                'section' => $sectionGids[$sectionName],
                            ],
                        ],
                    ];

                    // If the task is "Keyword Research", add the description with a hyperlink
                    if ($taskName === 'Related Keywords'.$append) {
                        $ahrefsURL = "https://ahrefs.com/keyword-generator/?country=us&input=".str_replace(" ","%20",$keywordName);
                        $taskPayload['html_notes'] = "<body>Hi there! Could you please help with the following?\n
Use the Ahrefs Keyword Generator to find related keywords with the highest search volume. Just click this <a href=\"$ahrefsURL\" target=\"_blank\">link</a> to get started.\n
Once you’ve gathered a list of semantic keywords, please submit them <a href=\"$yourDomain/dashboard/campaigns?id=1&edit=keywords\" target=\"_blank\">here</a>.\n• Make sure to separate each keyword with a comma.\n
Thank you so much for your help! 😊</body>";
                    }

                    if ($taskName === 'Topic'.$append) {
                        $taskPayload['html_notes'] = "<body>Hey there!\n
The keywords and related terms are on the “Submit Topic” page. Once you spot a topic that resonates with our audience, enter it and hit submit <a href=\"$yourDomain/dashboard/campaigns?id=1&edit=topic\" target=\"_blank\">here</a>.\n
Thanks, and happy brainstorming!</body>";
                    }

                    if ($taskName === 'Meta Details'.$append) {
                        $taskPayload['html_notes'] = "<body>Hey there!\n
When you visit this <a href=\"$yourDomain/dashboard/campaigns?id=1&edit=meta\" target=\"_blank\">page</a>, you’ll see the topic (or title) along with its description, plus a prompt that you can plug into ChatGPT.\n
Once ChatGPT returns ideas, go ahead and fill in the following fields on that same page:\n• <b>Meta Title</b> (<i>max 60 characters</i>)\n• <b>Meta Description</b> (<i>max 160 characters</i>)\n• <b>Slug</b> (<i>no spaces—use “-” instead</i>)\n
Feel free to tweak each one, just keep those character limits in mind and replace any spaces in the slug with hyphens.\n
Thanks, and have fun crafting those SEO-friendly details!</body>";
                    }

                    if ($taskName === 'Meta Image'.$append) {
                        $taskPayload['html_notes'] = "<body>Hi there! Could you please create a meta image with these details?<ul><li><b>Size:</b> 1200 × 675 pixels</li><li><b>Filename:</b> template-project.jpg</li><li><b>Reference:</b> If you need more info about the topic for your design, check out this <a href=\"$yourDomain/dashboard/campaigns?id=1&show=topic\" target=\"_blank\">link</a>.</li></ul>\nOnce it’s ready, just upload it <a href=\"$yourDomain/dashboard/campaigns?id=1&edit=metaimage\">here</a>.\n
Thanks so much! 😊</body>";
                    }

                    if ($taskName === 'Top Image'.$append) {
                        $taskPayload['html_notes'] = "<body>Hi there! Could you please create a top image with these specs?<ul><li><b>Size:</b> 857 × 482 pixels (<i>this image will appear at the top of the article/page</i>).</li><li><b>Filename:</b> featured-template-project.jpg</li><li><b>Reference:</b> If you need more info about the topic for your design, check out this <a href=\"$yourDomain/dashboard/campaigns?id=1&show=topic\" target=\"_blank\">link</a>.</li></ul>\nOnce it’s ready, just upload it <a href=\"$yourDomain/dashboard/campaigns?id=1&edit=metaimage\">here</a>.\n
Thanks a bunch! 😊</body>";
                    }

                    $task = $this->asanaPost(
                        'https://app.asana.com/api/1.0/tasks',
                        $taskPayload
                    );
                    //echo "Created Task \"{$taskName}\" GID={$task['gid']}\n";
                }
            }

            echo "Asana Project Created.";
        } catch (\Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function form(){
        $this->view('asana');
    }

    private function asanaPost(string $url, array $data): array
    {
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->token,
            ],
            CURLOPT_POSTFIELDS     => json_encode(['data' => $data]),
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $body = json_decode($response, true);
        if ($httpCode < 200 || $httpCode >= 300) {
            $message = $body['errors'][0]['message'] ?? 'Unknown error';
            throw new \Exception($message);
        }

        return $body['data'];
    }

    /**
     * Default method: Creates a sample project, sections, and tasks in Asana.
     */
}
