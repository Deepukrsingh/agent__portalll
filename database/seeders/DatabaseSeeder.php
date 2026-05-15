<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AgentProfile;
use App\Models\CompanyProfile;
use App\Models\JobPosting;
use App\Models\LicenseApplication;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@agentconnect.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Demo Agents
        $agentData = [
            ['name' => 'Rahul Sharma',   'email' => 'rahul@demo.com',   'city' => 'Mumbai',    'state' => 'Maharashtra', 'exp' => 5,  'spec' => 'Life Insurance',     'bio' => 'Experienced life insurance agent with a proven track record of client satisfaction.'],
            ['name' => 'Priya Patel',    'email' => 'priya@demo.com',   'city' => 'Ahmedabad', 'state' => 'Gujarat',     'exp' => 3,  'spec' => 'Health Insurance',   'bio' => 'Passionate about helping families secure their health and future.'],
            ['name' => 'Amit Verma',     'email' => 'amit@demo.com',    'city' => 'Delhi',     'state' => 'Delhi',       'exp' => 7,  'spec' => 'Motor Insurance',    'bio' => 'Motor insurance specialist with expertise in commercial vehicle policies.'],
            ['name' => 'Sneha Reddy',    'email' => 'sneha@demo.com',   'city' => 'Hyderabad', 'state' => 'Telangana',   'exp' => 2,  'spec' => 'Travel Insurance',   'bio' => 'Young and dynamic agent specializing in travel and personal accident policies.'],
            ['name' => 'Vikram Singh',   'email' => 'vikram@demo.com',  'city' => 'Jaipur',    'state' => 'Rajasthan',   'exp' => 10, 'spec' => 'Life Insurance',     'bio' => 'Senior agent with 10+ years building long-term client relationships across Rajasthan.'],
        ];

        foreach ($agentData as $data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make('password'),
                'role'     => 'agent',
            ]);
            AgentProfile::create([
                'user_id'          => $user->id,
                'city'             => $data['city'],
                'state'            => $data['state'],
                'experience_years' => $data['exp'],
                'specialization'   => $data['spec'],
                'bio'              => $data['bio'],
                'license_status'   => 'approved',
                'is_approved'      => true,
                'is_available'     => true,
                'phone'            => '+91 98765 ' . rand(10000, 99999),
            ]);
            LicenseApplication::create([
                'user_id'      => $user->id,
                'license_type' => $data['spec'],
                'status'       => 'approved',
            ]);
        }

        // Demo Companies
        $companyData = [
            ['name' => 'Future Generali India', 'email' => 'hr@futuregenerali.com', 'company' => 'Future Generali India Insurance', 'city' => 'Mumbai',  'state' => 'Maharashtra', 'about' => 'Future Generali India Insurance Co. Ltd. is a joint venture between Future Group and Generali Group. We are committed to providing best-in-class insurance solutions.'],
            ['name' => 'HDFC ERGO',             'email' => 'hr@hdfcergo.com',        'company' => 'HDFC ERGO General Insurance',     'city' => 'Pune',    'state' => 'Maharashtra', 'about' => 'HDFC ERGO is one of the leading general insurance companies in India, offering a wide range of insurance products.'],
            ['name' => 'Star Health',           'email' => 'hr@starhealth.com',      'company' => 'Star Health Insurance',           'city' => 'Chennai', 'state' => 'Tamil Nadu',  'about' => 'Star Health is India\'s first standalone health insurance company offering comprehensive health insurance products.'],
        ];

        foreach ($companyData as $data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make('password'),
                'role'     => 'company',
            ]);
            $company = CompanyProfile::create([
                'user_id'      => $user->id,
                'company_name' => $data['company'],
                'city'         => $data['city'],
                'state'        => $data['state'],
                'about'        => $data['about'],
                'industry'     => 'Insurance',
                'is_approved'  => true,
            ]);
        }

        // Job Postings
        $companies = User::where('role','company')->get();

        $jobs = [
            ['user_id' => $companies[0]->id, 'title' => 'Life Insurance Agent', 'city' => 'Mumbai', 'state' => 'Maharashtra', 'job_type' => 'Full-time', 'salary_range' => '₹3L–₹6L/year', 'exp_req' => '1-3 years', 'desc' => 'We are looking for motivated Life Insurance Agents to join our growing team. You will be responsible for prospecting new clients, explaining insurance products, and helping families secure their financial future.', 'req' => "IRDA license required\nStrong communication skills\nSales-oriented mindset\nLocal network in Mumbai"],
            ['user_id' => $companies[0]->id, 'title' => 'Health Insurance Advisor', 'city' => 'Pune', 'state' => 'Maharashtra', 'job_type' => 'Full-time', 'salary_range' => '₹2.5L–₹5L/year', 'exp_req' => 'Freshers welcome', 'desc' => 'Join Future Generali as a Health Insurance Advisor. Training and licensing support provided. Attractive incentive structure for top performers.', 'req' => "Graduate in any field\nGood interpersonal skills\nWillingness to travel"],
            ['user_id' => $companies[1]->id, 'title' => 'Motor Insurance Specialist', 'city' => 'Delhi', 'state' => 'Delhi', 'job_type' => 'Full-time', 'salary_range' => '₹4L–₹8L/year', 'exp_req' => '3+ years', 'desc' => 'HDFC ERGO is hiring Motor Insurance Specialists for the Delhi region. Handle commercial and personal vehicle insurance portfolios for HNI clients.', 'req' => "IRDA general insurance license\nMin 3 years experience\nKnowledge of motor vehicle regulations"],
            ['user_id' => $companies[2]->id, 'title' => 'Field Sales Agent – Health', 'city' => 'Hyderabad', 'state' => 'Telangana', 'job_type' => 'Contract', 'salary_range' => 'Commission-based', 'exp_req' => '0-2 years', 'desc' => 'Star Health Insurance is looking for energetic Field Sales Agents in Hyderabad. Join one of India\'s largest standalone health insurers.', 'req' => "Passion for sales\nTwo-wheeler preferred\nBasic computer skills"],
        ];

        foreach ($jobs as $job) {
            JobPosting::create([
                'user_id'             => $job['user_id'],
                'title'               => $job['title'],
                'city'                => $job['city'],
                'state'               => $job['state'],
                'job_type'            => $job['job_type'],
                'description'         => $job['desc'],
                'requirements'        => $job['req'],
                'salary_range'        => $job['salary_range'],
                'experience_required' => $job['exp_req'],
                'is_active'           => true,
            ]);
        }
    }
}
