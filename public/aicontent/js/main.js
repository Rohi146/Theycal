/**
 * Theycal API Integration Module
 * Handles interaction with the Gemini API
 */

// API configuration
const API_CONFIG = {
    key: "AIzaSyDa68SUAONKgjjGNL4hXBKJTd36zHkqwPA", // Use the key from script.js
    endpoint: "https://generativelanguage.googleapis.com/v1/models/gemini-pro:generateContent",
    backupEndpoint: "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent"
};

/**
 * Generate content using Gemini API
 * @param {string} query - The user's query
 * @returns {Promise<Object>} - The generated content or error
 */
async function generateContentWithGemini(query) {
    console.log("Generating content for:", query);
    
    // Create the prompt for the API
    const prompt = `Generate an SEO-optimized article about "${query}".
    
    Structure:
    1. Start with an engaging title (use the format "Title: Your Title Here")
    2. Write about 250 words of informative content
    3. Organize content into 3-4 paragraphs
    4. Include relevant keywords for "${query}"`;
    
    const requestBody = {
        contents: [{
            parts: [{
                text: prompt
            }]
        }]
    };
    
    try {
        // Try primary endpoint
        console.log("Trying primary endpoint...");
        const response = await fetch(`${API_CONFIG.endpoint}?key=${API_CONFIG.key}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(requestBody)
        });
        
        if (!response.ok) {
            throw new Error(`API request failed with status ${response.status}`);
        }
        
        const data = await response.json();
        return {
            success: true,
            data: data
        };
    } catch (primaryError) {
        console.error("Primary endpoint error:", primaryError);
        
        // Try backup endpoint if primary fails
        try {
            console.log("Trying backup endpoint...");
            const backupResponse = await fetch(`${API_CONFIG.backupEndpoint}?key=${API_CONFIG.key}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(requestBody)
            });
            
            if (!backupResponse.ok) {
                throw new Error(`Backup API request failed with status ${backupResponse.status}`);
            }
            
            const backupData = await backupResponse.json();
            return {
                success: true,
                data: backupData
            };
        } catch (backupError) {
            console.error("Backup endpoint error:", backupError);
            throw new Error("All API endpoints failed");
        }
    }
}

/**
 * Generate content ideas for different content types
 * @param {string} contentType - Type of content (blog, social, email, video)
 * @param {string} industry - Optional industry context
 * @returns {Promise<Object>} - Generated content ideas
 */
async function generateContentIdeasWithGemini(contentType, industry = 'general') {
    const promptTemplates = {
        blog: `Generate 5 compelling blog post title ideas for ${industry} industry. 
               Each should be attention-grabbing and SEO-friendly. 
               Format as a numbered list without descriptions.`,
               
        social: `Generate 5 engaging social media post ideas for ${industry} industry.
                These should be attention-grabbing and encourage engagement.
                Format as a numbered list without descriptions.`,
                
        email: `Generate 5 effective email subject lines and topics for ${industry} industry newsletters.
               These should have high open rates and provide value to subscribers.
               Format as a numbered list without descriptions.`,
               
        video: `Generate 5 engaging video content ideas for ${industry} industry.
               These should be visual, attention-grabbing, and provide value to viewers.
               Format as a numbered list without descriptions.`
    };
    
    const prompt = promptTemplates[contentType] || promptTemplates.blog;
    
    const requestBody = {
        contents: [{
            parts: [{
                text: prompt
            }]
        }],
        generationConfig: {
            temperature: 0.8,
            topP: 0.9,
            topK: 40
        }
    };
    
    try {
        // Try primary endpoint
        console.log("Generating content ideas for:", contentType);
        const response = await fetch(`${API_CONFIG.endpoint}?key=${API_CONFIG.key}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(requestBody)
        });
        
        if (!response.ok) {
            throw new Error(`API request failed with status ${response.status}`);
        }
        
        const data = await response.json();
        return {
            success: true,
            data: data,
            contentType: contentType
        };
    } catch (error) {
        console.error("Content idea generation error:", error);
        throw error;
    }
}

/**
 * Parse the response from Gemini API
 * @param {Object} apiResponse - The response from the API
 * @returns {Object} - Parsed title and content
 */
function parseGeminiResponse(apiResponse) {
    if (!apiResponse.candidates || apiResponse.candidates.length === 0 || 
        !apiResponse.candidates[0].content || !apiResponse.candidates[0].content.parts) {
        throw new Error("Invalid API response structure");
    }
    
    const text = apiResponse.candidates[0].content.parts[0].text;
    
    // Extract title and content
    const titleMatch = text.match(/^(?:Title:\s*)?(.+?)(?:\n|$)/i);
    const title = titleMatch ? titleMatch[1].trim() : null;
    
    // Get content after title
    let content = text;
    if (title && text.includes(title)) {
        content = text.substring(text.indexOf(title) + title.length).trim();
    }
    
    return {
        title: title || "Article",
        content: content || text
    };
}

/**
 * Parse content ideas from Gemini API response
 * @param {Object} apiResponse - The response from the API
 * @returns {Array} - Array of content ideas
 */
function parseContentIdeas(apiResponse) {
    if (!apiResponse.candidates || apiResponse.candidates.length === 0 || 
        !apiResponse.candidates[0].content || !apiResponse.candidates[0].content.parts) {
        throw new Error("Invalid API response structure");
    }
    
    const text = apiResponse.candidates[0].content.parts[0].text;
    
    // Extract numbered list items
    const ideas = [];
    const lines = text.split('\n');
    
    for (const line of lines) {
        const trimmedLine = line.trim();
        // Match numbered items or bullet points
        if (/^(\d+[\.\):]|[\*\-•])/.test(trimmedLine)) {
            // Remove the numbering/bullet and any leading/trailing whitespace
            const idea = trimmedLine.replace(/^(\d+[\.\):]|[\*\-•])\s*/, '').trim();
            if (idea) {
                ideas.push(idea);
            }
        } else if (trimmedLine && !trimmedLine.startsWith('Here') && !trimmedLine.includes('ideas')) {
            // Include non-empty lines that don't seem like introductory text
            ideas.push(trimmedLine);
        }
    }
    
    return ideas.slice(0, 5); // Return at most 5 ideas
}

// Export functions for use in other files
window.GeminiAPI = {
    generate: generateContentWithGemini,
    parse: parseGeminiResponse,
    generateIdeas: generateContentIdeasWithGemini,
    parseIdeas: parseContentIdeas
};
